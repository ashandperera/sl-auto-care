<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\InvoiceStatus;
use App\Enums\UserRole;
use App\Mail\InvoiceIssuedMail;
use App\Models\Booking;
use App\Models\User;
use App\Services\Invoice\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvoiceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true, 'features.invoices' => true]);
    }

    private function bookingWithPricedServices(): Booking
    {
        $booking = Booking::factory()->status(BookingStatus::CompletedReady)->create();
        $booking->items()->createMany([
            ['name_snapshot' => 'Full Detail', 'pricing_type_snapshot' => 'fixed', 'price_snapshot_minor' => 1500000, 'currency_snapshot' => 'LKR'],
            ['name_snapshot' => 'Wax', 'pricing_type_snapshot' => 'fixed', 'price_snapshot_minor' => 500000, 'currency_snapshot' => 'LKR'],
        ]);

        return $booking;
    }

    public function test_service_creates_draft_invoice_with_snapshotted_items_and_totals(): void
    {
        $booking = $this->bookingWithPricedServices();
        $actor = User::factory()->role(UserRole::Cashier)->create();

        $invoice = app(InvoiceService::class)->createForBooking($booking, $actor);

        $this->assertSame(InvoiceStatus::Draft, $invoice->status);
        $this->assertCount(2, $invoice->items);
        $this->assertSame(2000000, $invoice->subtotal_minor);
        $this->assertSame(2000000, $invoice->total_minor);
        $this->assertStringStartsWith('INV-', $invoice->number);
    }

    public function test_issuing_renders_pdf_to_private_storage(): void
    {
        Storage::fake('local');
        $booking = $this->bookingWithPricedServices();
        $actor = User::factory()->role(UserRole::Cashier)->create();
        $service = app(InvoiceService::class);

        $invoice = $service->createForBooking($booking, $actor);
        $service->issue($invoice);

        $this->assertSame(InvoiceStatus::Issued, $invoice->fresh()->status);
        Storage::disk('local')->assertExists("invoices/{$invoice->number}.pdf");
        $this->assertNotNull($invoice->fresh()->issued_at);
    }

    public function test_cashier_can_create_invoice_from_completed_booking_over_http(): void
    {
        Storage::fake('local');
        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $booking = $this->bookingWithPricedServices();

        $this->actingAs($cashier)
            ->post("/admin/invoices/from-booking/{$booking->reference}")
            ->assertRedirect();

        $this->assertDatabaseHas('invoices', ['booking_id' => $booking->id, 'status' => 'draft']);
    }

    public function test_download_is_blocked_for_guests_and_allowed_for_staff(): void
    {
        Storage::fake('local');
        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $service = app(InvoiceService::class);
        $invoice = $service->issue($service->createForBooking($this->bookingWithPricedServices(), $cashier));

        // Guest blocked
        $this->get("/admin/invoices/{$invoice->number}/download")->assertRedirect(route('staff-portal.login'));

        // Staff allowed
        $this->actingAs($cashier)
            ->get("/admin/invoices/{$invoice->number}/download")
            ->assertOk()
            ->assertDownload("{$invoice->number}.pdf");
    }

    public function test_issuing_emails_the_invoice_to_the_customer(): void
    {
        Storage::fake('local');
        Mail::fake();
        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $booking = $this->bookingWithPricedServices();
        $booking->update(['customer_email' => 'owner@example.com']);
        $service = app(InvoiceService::class);

        $invoice = $service->issue($service->createForBooking($booking->fresh(), $cashier));

        Mail::assertSent(
            InvoiceIssuedMail::class,
            fn ($m) => $m->hasTo('owner@example.com'),
        );
        $this->assertDatabaseHas('notification_logs', [
            'type' => 'invoice_issued', 'status' => 'sent', 'booking_id' => $invoice->booking_id,
        ]);
    }

    public function test_invoice_detail_page_renders(): void
    {
        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $invoice = app(InvoiceService::class)->createForBooking($this->bookingWithPricedServices(), $cashier);

        $this->actingAs($cashier)->get("/admin/invoices/{$invoice->number}")
            ->assertOk()
            ->assertSee($invoice->number)
            ->assertSee('Line items')
            ->assertSee('Full Detail');
    }

    public function test_only_admin_can_void(): void
    {
        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $admin = User::factory()->admin()->create();
        $invoice = app(InvoiceService::class)->createForBooking($this->bookingWithPricedServices(), $cashier);

        $this->actingAs($cashier)
            ->patch("/admin/invoices/{$invoice->number}/void")
            ->assertForbidden();

        $this->actingAs($admin)
            ->patch("/admin/invoices/{$invoice->number}/void")
            ->assertRedirect();

        $this->assertSame(InvoiceStatus::Void, $invoice->fresh()->status);
    }

    public function test_paid_invoice_cannot_be_voided(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $service = app(InvoiceService::class);
        $invoice = $service->markPaid($service->issue($service->createForBooking($this->bookingWithPricedServices(), $admin)));

        $this->expectException(\RuntimeException::class);
        $service->void($invoice);
    }

    public function test_cashier_advances_booking_from_desk(): void
    {
        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $booking = Booking::factory()->status(BookingStatus::Approved)->create();

        $this->actingAs($cashier)
            ->patch("/admin/desk/{$booking->reference}/transition", ['to_status' => 'customer_arrived'])
            ->assertRedirect();

        $this->assertSame(BookingStatus::CustomerArrived, $booking->fresh()->status);
    }
}
