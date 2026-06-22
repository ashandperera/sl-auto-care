<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffPortalAuthTest extends TestCase
{
    use RefreshDatabase;

    private string $password = 'StaffPortal-Secret-123!';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'features.phase_two' => true,
            'features.staff_accounts' => true,
        ]);
    }

    private function staff(UserRole $role = UserRole::Admin): User
    {
        return User::factory()->role($role)->create([
            'password' => Hash::make($this->password),
        ]);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('staff-portal.login'));
    }

    public function test_routes_are_hidden_when_feature_disabled(): void
    {
        config(['features.staff_accounts' => false]);

        $this->get('/admin/login')->assertNotFound();
        $this->get('/admin')->assertNotFound();
    }

    public function test_staff_can_sign_in_and_reach_dashboard(): void
    {
        $user = $this->staff();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => $this->password,
        ])->assertRedirect(route('staff-portal.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('staff_access_logs', [
            'result' => 'success',
            'context' => 'phase2_staff_portal',
        ]);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = $this->staff();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseHas('staff_access_logs', ['result' => 'failure']);
    }

    public function test_customer_account_cannot_sign_in_to_staff_portal(): void
    {
        $customer = User::factory()->role(UserRole::Customer)->create([
            'password' => Hash::make($this->password),
        ]);

        $this->post('/admin/login', [
            'email' => $customer->email,
            'password' => $this->password,
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_staff_cannot_sign_in(): void
    {
        $user = $this->staff();
        $user->update(['is_active' => false]);

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => $this->password,
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_cashier_cannot_be_treated_as_admin(): void
    {
        $cashier = $this->staff(UserRole::Cashier);

        $this->assertFalse($cashier->isAdmin());
        $this->assertTrue($cashier->isStaff());
    }

    public function test_logout_clears_session(): void
    {
        $user = $this->staff();

        $this->actingAs($user)->post('/admin/logout')
            ->assertRedirect(route('staff-portal.login'));

        $this->assertGuest();
        $this->assertDatabaseHas('staff_access_logs', ['result' => 'logout']);
    }

    public function test_create_staff_command_creates_super_admin(): void
    {
        $this->artisan('staff:create', [
            '--name' => 'Owner',
            '--email' => 'owner@example.com',
            '--role' => 'super_admin',
            '--password' => 'a-very-strong-password',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'email' => 'owner@example.com',
            'role' => UserRole::SuperAdmin->value,
            'is_active' => true,
        ]);
    }

    public function test_create_staff_command_rejects_customer_role(): void
    {
        $this->artisan('staff:create', [
            '--name' => 'Nope',
            '--email' => 'nope@example.com',
            '--role' => 'customer',
            '--password' => 'a-very-strong-password',
        ])->assertExitCode(1);
    }
}
