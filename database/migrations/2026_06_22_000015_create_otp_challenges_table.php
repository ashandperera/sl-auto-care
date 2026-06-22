<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One-time passcodes for passwordless customer authentication and (later)
 * WhatsApp number verification (spec §28). Only the HASH of the code is stored
 * — never the plain code (D-012). Challenges expire and cap verification
 * attempts to resist brute force.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('otp_challenges', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 16)->default('email');   // email|whatsapp
            $table->string('identifier');                       // normalised email / phone
            $table->string('purpose', 32)->default('login');    // login|verify_phone
            $table->string('code_hash');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();

            $table->index(['channel', 'identifier', 'purpose']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_challenges');
    }
};
