<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Owner-manageable business values (address, phone, hours, prices rules, loyalty,
 * SEO defaults, etc.). Secrets never live here — they stay in .env (spec §60).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group')->index();      // e.g. business, social, booking, loyalty, seo
            $table->string('type')->default('string'); // string|text|bool|int|json|email|url
            $table->longText('value')->nullable();
            $table->string('label')->nullable();
            $table->boolean('is_placeholder')->default(false); // unconfirmed business value
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_settings');
    }
};
