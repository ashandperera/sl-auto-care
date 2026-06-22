<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemHealthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true]);
    }

    public function test_admin_cannot_view_system_health(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/system/health')->assertForbidden();
    }

    public function test_super_admin_sees_health_checks(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->get('/admin/system/health')
            ->assertOk()
            ->assertSee('System health')
            ->assertSee('Database')
            ->assertSee('Private storage writable')
            ->assertSee('Laravel');
    }
}
