<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Append-only audit trail of every booking status change (spec §34, §62). One row
 * per transition: who changed it, from→to, an optional reason, and when. Never
 * updated or deleted — drives history views and completed-service statistics.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_status_transitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->string('reason')->nullable();
            $table->timestamp('created_at')->nullable()->index();

            $table->index(['booking_id', 'created_at']);
            $table->index('to_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_status_transitions');
    }
};
