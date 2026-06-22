<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true]);
    }

    public function test_admin_cannot_access_staff_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/staff')->assertForbidden();
    }

    public function test_super_admin_sees_only_staff_accounts(): void
    {
        $super = User::factory()->superAdmin()->create(['name' => 'Owner']);
        User::factory()->admin()->create(['name' => 'Adam Admin']);
        User::factory()->role(UserRole::Customer)->create(['name' => 'Cara Customer']);

        $this->actingAs($super)->get('/admin/staff')
            ->assertOk()
            ->assertSee('Adam Admin')
            ->assertDontSee('Cara Customer');
    }

    public function test_super_admin_creates_a_cashier(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->post('/admin/staff', [
            'name' => 'New Cashier',
            'email' => 'cashier@example.com',
            'role' => 'cashier',
            'password' => 'a-very-strong-password',
            'password_confirmation' => 'a-very-strong-password',
        ])->assertRedirect(route('staff-portal.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'cashier@example.com', 'role' => 'cashier', 'is_active' => true]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'staff.create']);
    }

    public function test_password_must_be_confirmed_and_strong(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->post('/admin/staff', [
            'name' => 'Weak', 'email' => 'weak@example.com', 'role' => 'cashier',
            'password' => 'short', 'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'weak@example.com']);
    }

    public function test_cannot_create_a_customer_role_here(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->post('/admin/staff', [
            'name' => 'X', 'email' => 'x@example.com', 'role' => 'customer',
            'password' => 'a-very-strong-password', 'password_confirmation' => 'a-very-strong-password',
        ])->assertSessionHasErrors('role');
    }

    public function test_super_admin_updates_role_and_active_status(): void
    {
        $super = User::factory()->superAdmin()->create();
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($super)->patch("/admin/staff/{$cashier->id}", [
            'name' => $cashier->name, 'email' => $cashier->email, 'role' => 'admin', 'is_active' => '0',
        ])->assertRedirect(route('staff-portal.users.index'));

        $cashier->refresh();
        $this->assertSame(UserRole::Admin, $cashier->role);
        $this->assertFalse($cashier->is_active);
    }

    public function test_super_admin_cannot_demote_themselves(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->patch("/admin/staff/{$super->id}", [
            'name' => $super->name, 'email' => $super->email, 'role' => 'admin', 'is_active' => '1',
        ])->assertRedirect();

        $this->assertSame(UserRole::SuperAdmin, $super->fresh()->role);
    }

    public function test_super_admin_cannot_deactivate_themselves(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->patch("/admin/staff/{$super->id}", [
            'name' => $super->name, 'email' => $super->email, 'role' => 'super_admin', 'is_active' => '0',
        ]);

        $this->assertTrue($super->fresh()->is_active);
    }

    public function test_super_admin_cannot_delete_own_account(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->delete("/admin/staff/{$super->id}");

        $this->assertDatabaseHas('users', ['id' => $super->id, 'deleted_at' => null]);
    }

    public function test_optional_password_change_on_update(): void
    {
        $super = User::factory()->superAdmin()->create();
        $cashier = User::factory()->cashier()->create(['password' => Hash::make('original-password-123')]);

        $this->actingAs($super)->patch("/admin/staff/{$cashier->id}", [
            'name' => $cashier->name, 'email' => $cashier->email, 'role' => 'cashier', 'is_active' => '1',
            'password' => 'brand-new-password-123', 'password_confirmation' => 'brand-new-password-123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('brand-new-password-123', $cashier->fresh()->password));
    }
}
