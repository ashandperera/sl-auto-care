<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-year counter for concurrency-safe, human-readable booking references
 * (SL-YYYY-NNNNNN). The generator increments under a row lock inside the booking
 * transaction so two simultaneous submissions never collide (spec §15).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reference_counters', function (Blueprint $table) {
            $table->id();
            $table->string('scope');               // e.g. "booking:2026"
            $table->unsignedBigInteger('last_number')->default(0);
            $table->timestamps();

            $table->unique('scope');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reference_counters');
    }
};
