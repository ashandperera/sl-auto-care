<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('source')->default('public_web');

            // Contact snapshot — retained even after a Phase 2 customer profile changes.
            $table->string('customer_name');
            $table->string('customer_phone_display');
            $table->string('customer_phone_normalised')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_email_normalised')->nullable();

            // Vehicle
            $table->string('vehicle_registration_display')->nullable();
            $table->string('vehicle_registration_normalised')->nullable();
            $table->string('vehicle_type');
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();

            // Request
            $table->date('preferred_date');
            $table->string('preferred_time_label');
            $table->text('notes')->nullable();

            $table->string('status')->default('requested');

            // Consent (privacy required; marketing stored independently) — spec §22.
            $table->boolean('privacy_consent')->default(false);
            $table->timestamp('privacy_consent_at')->nullable();
            $table->boolean('marketing_consent')->default(false);
            $table->timestamp('marketing_consent_at')->nullable();
            $table->string('consent_version')->nullable();

            // Phase 1 staff viewer fields
            $table->text('internal_note')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamp('archived_at')->nullable();

            // Duplicate-submission protection
            $table->string('idempotency_key')->nullable()->unique();

            $table->timestamps();
            $table->softDeletes();

            $table->index('customer_phone_normalised');
            $table->index('vehicle_registration_normalised');
            $table->index('preferred_date');
            $table->index(['status', 'preferred_date']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
