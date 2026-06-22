<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Outbound customer-notification history (spec §41). The unique `dedupe_key`
 * guarantees idempotency: a notification (e.g. "vehicle ready" for a given
 * booking) is sent at most once even if the triggering transition is retried.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->string('channel', 16)->default('email');
            $table->string('type', 48);                 // e.g. completed_ready
            $table->string('recipient')->nullable();
            $table->string('dedupe_key')->unique();
            $table->string('status', 16)->default('sent'); // sent|failed|skipped
            $table->text('error')->nullable();
            $table->timestamp('created_at')->nullable()->index();

            $table->index(['booking_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
