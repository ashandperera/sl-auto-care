<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 2 booking-engine columns: scheduling, staff assignment and the
 * cancellation reason. The full status history lives in
 * `booking_status_transitions`; `status_changed_at` is a denormalised cache of
 * the latest change for cheap sorting on the board.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dateTime('scheduled_for')->nullable()->after('preferred_time_label');
            $table->foreignId('assigned_to')->nullable()->after('status')
                ->constrained('users')->nullOnDelete();
            $table->string('cancellation_reason')->nullable()->after('assigned_to');
            $table->timestamp('status_changed_at')->nullable()->after('cancellation_reason');

            $table->index('scheduled_for');
            $table->index('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_to');
            $table->dropColumn(['scheduled_for', 'cancellation_reason', 'status_changed_at']);
        });
    }
};
