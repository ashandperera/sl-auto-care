<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Mail\OtpCodeMail;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.customer_accounts' => true]);
    }

    public function test_area_is_hidden_when_feature_disabled(): void
    {
        config(['features.customer_accounts' => false]);

        $this->get('/account/login')->assertNotFound();
        $this->get('/account')->assertNotFound();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/account')->assertRedirect(route('account.login'));
    }

    public function test_full_email_otp_login_creates_and_authenticates_customer(): void
    {
        Mail::fake();

        $this->post('/account/login', ['email' => 'NewUser@Example.com'])
            ->assertRedirect(route('account.verify'));

        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $this->post('/account/verify', ['code' => $code])
            ->assertRedirect(route('account.dashboard'));

        $this->assertauthenticatedCustomer('newuser@example.com');
    }

    public function test_wrong_code_does_not_authenticate(): void
    {
        Mail::fake();
        $this->post('/account/login', ['email' => 'person@example.com']);

        $this->withSession(['account.otp_email' => 'person@example.com'])
            ->post('/account/verify', ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_dashboard_shows_bookings_matched_by_email(): void
    {
        $customer = User::factory()->role(UserRole::Customer)->create(['email' => 'match@example.com']);
        $mine = Booking::factory()->create(['customer_email_normalised' => 'match@example.com', 'customer_name' => 'Mine']);
        $other = Booking::factory()->create(['customer_email_normalised' => 'someone@else.com', 'customer_name' => 'Theirs']);

        $this->actingAs($customer)->get('/account')
            ->assertOk()
            ->assertSee($mine->reference)
            ->assertDontSee($other->reference);
    }

    public function test_customer_cannot_open_another_customers_booking(): void
    {
        $customer = User::factory()->role(UserRole::Customer)->create(['email' => 'me@example.com']);
        $foreign = Booking::factory()->create(['customer_email_normalised' => 'notme@example.com', 'user_id' => null]);

        $this->actingAs($customer)->get("/account/bookings/{$foreign->reference}")->assertNotFound();
    }

    public function test_staff_user_is_not_treated_as_customer(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/account')->assertRedirect(route('account.login'));
    }

    public function test_customer_can_update_profile(): void
    {
        $customer = User::factory()->role(UserRole::Customer)->create();

        $this->actingAs($customer)->patch('/account/profile', [
            'name' => 'Updated Name',
            'phone' => '0771234567',
        ])->assertRedirect(route('account.profile'));

        $this->assertSame('Updated Name', $customer->fresh()->name);
        $this->assertNotNull($customer->fresh()->phone_normalised);
    }

    private function assertauthenticatedCustomer(string $email): void
    {
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => $email, 'role' => UserRole::Customer->value]);
    }
}
