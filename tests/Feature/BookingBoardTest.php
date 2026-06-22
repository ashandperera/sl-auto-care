<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingBoardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true]);
    }

    public function test_cashier_cannot_access_admin_board(): void
    {
        $cashier = User::factory()->role(UserRole::Cashier)->create();

        $this->actingAs($cashier)->get('/admin/bookings')->assertForbidden();
    }

    public function test_admin_sees_board_with_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create(['customer_name' => 'Jane Tester']);

        $this->actingAs($admin)->get('/admin/bookings')
            ->assertOk()
            ->assertSee('Jane Tester')
            ->assertSee($booking->reference);
    }

    public function test_board_filters_by_status(): void
    {
        $admin = User::factory()->admin()->create();
        $approved = Booking::factory()->status(BookingStatus::Approved)->create(['customer_name' => 'Approved Person']);
        $requested = Booking::factory()->create(['customer_name' => 'Requested Person']);

        $this->actingAs($admin)->get('/admin/bookings?status=approved')
            ->assertOk()
            ->assertSee('Approved Person')
            ->assertDontSee('Requested Person');
    }

    public function test_booking_detail_page_renders(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create();
        $booking->items()->createMany([
            ['name_snapshot' => 'Full Detail', 'pricing_type_snapshot' => 'fixed',
                'price_snapshot_minor' => 1500000, 'currency_snapshot' => 'LKR'],
            // Enquiry item: null price → renders the pricing-type label, not money.
            ['name_snapshot' => 'Accident Repairs', 'pricing_type_snapshot' => 'enquiry',
                'price_snapshot_minor' => null, 'currency_snapshot' => 'LKR'],
        ]);

        $this->actingAs($admin)->get("/admin/bookings/{$booking->reference}")
            ->assertOk()
            ->assertSee($booking->reference)
            ->assertSee('Full Detail')
            ->assertSee('Accident Repairs')
            ->assertSee('Status history');
    }

    public function test_admin_can_transition_a_booking(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create(); // requested

        $this->actingAs($admin)
            ->patch("/admin/bookings/{$booking->reference}/transition", ['to_status' => 'approved'])
            ->assertRedirect();

        $this->assertSame(BookingStatus::Approved, $booking->fresh()->status);
        $this->assertDatabaseHas('booking_status_transitions', [
            'booking_id' => $booking->id,
            'to_status' => 'approved',
            'changed_by' => $admin->id,
        ]);
    }

    public function test_invalid_transition_shows_error_and_keeps_status(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create(); // requested

        $this->actingAs($admin)
            ->patch("/admin/bookings/{$booking->reference}/transition", ['to_status' => 'collected_closed'])
            ->assertRedirect();

        $this->assertSame(BookingStatus::Requested, $booking->fresh()->status);
        $this->assertDatabaseMissing('booking_status_transitions', ['booking_id' => $booking->id]);
    }

    public function test_admin_can_assign_staff(): void
    {
        $admin = User::factory()->admin()->create();
        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $booking = Booking::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/bookings/{$booking->reference}/assign", ['assigned_to' => $cashier->id])
            ->assertRedirect();

        $this->assertSame($cashier->id, $booking->fresh()->assigned_to);
    }
}
