<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Invoices (spec §15, §41). Money stored as integer minor units (D-011). The
 * rendered PDF lives in PRIVATE storage; `pdf_path` is served only through an
 * authorised, policy-checked download route (D-012). Customer details are
 * snapshotted so later profile edits never rewrite an issued invoice.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();          // INV-YYYY-NNNNNN
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('status')->default('draft')->index();

            // Customer snapshot
            $table->string('customer_name');
            $table->string('customer_phone_display')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('vehicle_label')->nullable();

            // Money (minor units)
            $table->unsignedBigInteger('subtotal_minor')->default(0);
            $table->unsignedBigInteger('discount_minor')->default(0);
            $table->unsignedBigInteger('tax_minor')->default(0);
            $table->unsignedBigInteger('total_minor')->default(0);
            $table->string('currency', 3)->default('LKR');

            $table->text('notes')->nullable();
            $table->string('pdf_path')->nullable();      // private disk path

            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('booking_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
