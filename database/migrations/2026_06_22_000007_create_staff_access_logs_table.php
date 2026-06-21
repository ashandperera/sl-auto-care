<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Security history for the protected staff areas (Phase 1 booking viewer login,
 * later staff logins). Never stores the entered password.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_access_logs', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('result'); // success|failure|logout|timeout
            $table->string('context')->default('phase1_booking_viewer');
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_access_logs');
    }
};
