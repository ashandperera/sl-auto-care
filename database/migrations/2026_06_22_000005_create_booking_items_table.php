<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Immutable per-booking snapshot of selected services (spec §19, §22). Editing a
 * service later must not change historical bookings, so name/price/pricing type
 * are copied here at booking time.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name_snapshot');
            $table->string('pricing_type_snapshot')->default('fixed');
            $table->unsignedBigInteger('price_snapshot_minor')->nullable();
            $table->string('currency_snapshot', 3)->default('LKR');
            $table->timestamps();

            $table->index('booking_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_items');
    }
};
