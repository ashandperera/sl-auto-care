<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Services\Settings\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true]);
    }

    public function test_admin_cannot_open_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/settings')->assertForbidden();
    }

    public function test_super_admin_sees_settings_form(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->get('/admin/settings')
            ->assertOk()
            ->assertSee('Business settings')
            ->assertSee('Business name');
    }

    public function test_super_admin_updates_a_setting_and_it_is_audited(): void
    {
        $super = User::factory()->superAdmin()->create();
        $settings = app(SettingService::class);

        $payload = ['settings' => []];
        foreach (SettingService::DEFINITIONS as $key => $def) {
            $payload['settings'][$key] = $key === 'business.name' ? 'Brand New Name' : (string) $settings->get($key);
        }

        $this->actingAs($super)->patch('/admin/settings', $payload)
            ->assertRedirect(route('staff-portal.settings.edit'));

        $this->assertSame('Brand New Name', app(SettingService::class)->get('business.name'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'settings.update', 'user_id' => $super->id]);
    }
}
