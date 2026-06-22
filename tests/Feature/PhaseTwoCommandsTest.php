<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseTwoCommandsTest extends TestCase
{
    use RefreshDatabase;

    public function test_link_command_backfills_user_id_by_email(): void
    {
        $customer = User::factory()->role(UserRole::Customer)->create(['email' => 'link@example.com']);
        $booking = Booking::factory()->create([
            'user_id' => null,
            'customer_email_normalised' => 'link@example.com',
        ]);
        $unmatched = Booking::factory()->create([
            'user_id' => null,
            'customer_email_normalised' => 'nobody@example.com',
            'customer_phone_normalised' => null,
        ]);

        $this->artisan('phase-two:link-phase-one-data')->assertExitCode(0);

        $this->assertSame($customer->id, $booking->fresh()->user_id);
        $this->assertNull($unmatched->fresh()->user_id);
    }

    public function test_link_command_dry_run_writes_nothing(): void
    {
        $customer = User::factory()->role(UserRole::Customer)->create(['email' => 'dry@example.com']);
        $booking = Booking::factory()->create(['user_id' => null, 'customer_email_normalised' => 'dry@example.com']);

        $this->artisan('phase-two:link-phase-one-data --dry-run')->assertExitCode(0);

        $this->assertNull($booking->fresh()->user_id);
    }

    public function test_link_command_matches_by_phone_when_no_email(): void
    {
        $customer = User::factory()->role(UserRole::Customer)->create([
            'email' => 'phoneuser@example.com',
            'phone_normalised' => '+94771234567',
        ]);
        $booking = Booking::factory()->create([
            'user_id' => null,
            'customer_email_normalised' => null,
            'customer_phone_normalised' => '+94771234567',
        ]);

        $this->artisan('phase-two:link-phase-one-data')->assertExitCode(0);

        $this->assertSame($customer->id, $booking->fresh()->user_id);
    }

    public function test_preflight_passes_on_test_environment(): void
    {
        $this->artisan('app:preflight')->assertExitCode(0);
    }
}
