<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true]);
    }

    public function test_admin_cannot_export_only_super_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/customers/export')->assertForbidden();
    }

    public function test_super_admin_downloads_csv_and_action_is_audited(): void
    {
        $super = User::factory()->superAdmin()->create();
        User::factory()->role(UserRole::Customer)->create(['name' => 'Jane Customer', 'email' => 'jane@example.com']);

        $response = $this->actingAs($super)->get('/admin/customers/export');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $content = $response->streamedContent();
        $this->assertStringContainsString('Jane Customer', $content);
        $this->assertStringContainsString('jane@example.com', $content);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'customers.export',
            'user_id' => $super->id,
        ]);
    }

    public function test_csv_neutralises_formula_injection(): void
    {
        $super = User::factory()->superAdmin()->create();
        // Malicious name that would execute as a formula in a spreadsheet.
        User::factory()->role(UserRole::Customer)->create(['name' => '=cmd|/c calc', 'email' => 'evil@example.com']);

        $content = $this->actingAs($super)->get('/admin/customers/export')->streamedContent();

        $this->assertStringContainsString("'=cmd|/c calc", $content);
        $this->assertStringNotContainsString(',=cmd', $content);
    }

    public function test_export_includes_marketing_consent_from_linked_bookings(): void
    {
        $super = User::factory()->superAdmin()->create();
        $customer = User::factory()->role(UserRole::Customer)->create(['name' => 'Optin Person']);
        Booking::factory()->create(['user_id' => $customer->id, 'marketing_consent' => true]);

        $content = $this->actingAs($super)->get('/admin/customers/export')->streamedContent();

        $this->assertMatchesRegularExpression('/Optin Person.*,Yes/', $content);
    }
}
