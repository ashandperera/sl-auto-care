<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\StaffBookingAlertMail;
use App\Models\Booking;
use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, ServiceSeeder::class]);
    }

    /** @return array<string, mixed> */
    private function validPayload(array $overrides = []): array
    {
        $ids = Service::query()->active()->take(2)->pluck('id')->all();

        return array_merge([
            'customer_name' => 'Nimal Perera',
            'customer_phone' => '077 123 4567',
            'customer_email' => 'nimal@example.com',
            'vehicle_registration' => 'abc-1234',
            'vehicle_type' => 'suv',
            'vehicle_make' => 'Toyota',
            'vehicle_model' => 'Prado',
            'services' => $ids,
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time' => '9:30 AM',
            'notes' => 'Please inspect rear seat.',
            'privacy_consent' => '1',
            'marketing_consent' => '1',
            'idempotency_token' => 'tok-'.uniqid(),
            'website' => '',
        ], $overrides);
    }

    public function test_a_valid_booking_is_stored_with_items_and_reference(): void
    {
        Mail::fake();

        $response = $this->post('/book', $this->validPayload());

        $booking = Booking::query()->latest('id')->first();
        $this->assertNotNull($booking);
        $response->assertRedirect(route('booking.success', $booking->reference));

        $this->assertMatchesRegularExpression('/^SL-\d{4}-\d{6}$/', $booking->reference);
        $this->assertSame(2, $booking->items()->count());
        $this->assertSame('+94771234567', $booking->customer_phone_normalised);
        $this->assertSame('ABC1234', $booking->vehicle_registration_normalised);
        $this->assertTrue($booking->privacy_consent);
        $this->assertTrue($booking->marketing_consent);

        Mail::assertSent(StaffBookingAlertMail::class);
    }

    public function test_references_are_unique(): void
    {
        Mail::fake();
        $this->post('/book', $this->validPayload());
        $this->post('/book', $this->validPayload());
        $this->assertSame(2, Booking::query()->distinct()->count('reference'));
    }

    public function test_past_preferred_date_is_rejected(): void
    {
        $this->post('/book', $this->validPayload(['preferred_date' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('preferred_date');
        $this->assertSame(0, Booking::query()->count());
    }

    public function test_inactive_service_is_rejected(): void
    {
        $inactive = Service::factory()->inactive()->create();
        $this->post('/book', $this->validPayload(['services' => [$inactive->id]]))
            ->assertSessionHasErrors('services');
        $this->assertSame(0, Booking::query()->count());
    }

    public function test_privacy_consent_is_required(): void
    {
        $payload = $this->validPayload();
        unset($payload['privacy_consent']);
        $this->post('/book', $payload)->assertSessionHasErrors('privacy_consent');
    }

    public function test_invalid_phone_is_rejected(): void
    {
        $this->post('/book', $this->validPayload(['customer_phone' => '123']))
            ->assertSessionHasErrors('customer_phone');
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->post('/book', $this->validPayload(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');
        $this->assertSame(0, Booking::query()->count());
    }

    public function test_duplicate_submission_is_idempotent(): void
    {
        Mail::fake();
        $payload = $this->validPayload(['idempotency_token' => 'same-token']);
        $this->post('/book', $payload);
        $this->post('/book', $payload);
        $this->assertSame(1, Booking::query()->count());
    }

    public function test_mail_failure_does_not_lose_the_booking(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->post('/book', $this->validPayload());

        $booking = Booking::query()->latest('id')->first();
        $this->assertNotNull($booking, 'Booking must persist even when the alert email fails.');
        $this->assertDatabaseHas('mail_logs', ['booking_id' => $booking->id, 'status' => 'failed']);
    }
}
