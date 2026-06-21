<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\BookingViewerAuth;
use App\Models\Booking;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffBookingViewerTest extends TestCase
{
    use RefreshDatabase;

    private string $password = 'StaffSecret-123!';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingsSeeder::class);
        config([
            'business.booking_viewer.username' => 'sl_booking_viewer',
            'business.booking_viewer.password_hash' => Hash::make($this->password),
        ]);
    }

    public function test_viewer_requires_authentication(): void
    {
        $this->get('/staff/bookings')->assertRedirect(route('staff.login'));
    }

    public function test_login_succeeds_with_correct_credentials(): void
    {
        $this->post('/staff/login', [
            'username' => 'sl_booking_viewer',
            'password' => $this->password,
        ])->assertRedirect(route('staff.bookings.index'));

        $this->assertDatabaseHas('staff_access_logs', ['result' => 'success']);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->post('/staff/login', [
            'username' => 'sl_booking_viewer',
            'password' => 'wrong',
        ])->assertSessionHasErrors('username');

        $this->assertDatabaseHas('staff_access_logs', ['result' => 'failure']);
    }

    public function test_authenticated_viewer_can_list_and_filter(): void
    {
        Booking::factory()->create(['customer_name' => 'Searchable Person', 'reference' => 'SL-2026-009999']);
        Booking::factory()->count(3)->create();

        $this->withSession([BookingViewerAuth::SESSION_AUTHED => true, BookingViewerAuth::SESSION_LAST_ACTIVITY => time()])
            ->get('/staff/bookings?q=SL-2026-009999')
            ->assertOk()
            ->assertSee('Searchable Person');
    }

    public function test_viewer_can_save_note_and_mark_contacted(): void
    {
        $booking = Booking::factory()->create();
        $session = [BookingViewerAuth::SESSION_AUTHED => true, BookingViewerAuth::SESSION_LAST_ACTIVITY => time()];

        $this->withSession($session)->patch("/staff/bookings/{$booking->reference}/note", ['internal_note' => 'Called twice'])
            ->assertRedirect();
        $this->withSession($session)->patch("/staff/bookings/{$booking->reference}/contacted")
            ->assertRedirect();

        $booking->refresh();
        $this->assertSame('Called twice', $booking->internal_note);
        $this->assertNotNull($booking->contacted_at);
    }
}
