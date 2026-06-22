<?php

declare(strict_types=1);

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 2 extends the base users table with role, activation and contact
     * columns. Email and password become nullable to support future phone-first,
     * OTP-only customer accounts (spec §7, D-004); staff always have both.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default(UserRole::Customer->value)->after('id')->index();
            $table->boolean('is_active')->default(true)->after('password');
            $table->string('phone_display', 32)->nullable()->after('email');
            $table->string('phone_normalised', 32)->nullable()->after('phone_display')->index();
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->softDeletes();
        });

        // Customers may register without an email or password (OTP-only); staff
        // accounts always set both. Existing unique index on email is retained —
        // MariaDB permits multiple NULLs under a UNIQUE constraint.
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'is_active', 'phone_display', 'phone_normalised',
                'last_login_at', 'deleted_at',
            ]);
        });
    }
};
