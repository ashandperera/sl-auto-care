<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Creates (or reactivates) a staff portal account. Intended to bootstrap the
 * first super_admin and to add cashiers/admins from the server shell. Passwords
 * are prompted in a hidden prompt when not supplied, and never echoed or logged.
 */
class CreateStaffUser extends Command
{
    protected $signature = 'staff:create
        {--name= : Full name}
        {--email= : Login email (unique)}
        {--role=admin : Role: cashier|admin|super_admin}
        {--phone= : Optional contact phone}
        {--password= : Password (omit to be prompted securely)}';

    protected $description = 'Create a staff portal account (cashier, admin or super_admin).';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Full name');
        $email = $this->option('email') ?: $this->ask('Login email');
        $roleInput = (string) $this->option('role');
        $phone = $this->option('phone');

        $role = UserRole::tryFrom($roleInput);
        if ($role === null || ! $role->isStaff()) {
            $this->error("Invalid role '{$roleInput}'. Use: cashier, admin or super_admin.");

            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Password (min 12 chars)');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:12', 'max:200'],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $existing = User::where('email', $email)->first();
        if ($existing !== null) {
            $this->error("A user with email {$email} already exists (id {$existing->id}).");

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'phone_display' => $phone ?: null,
            'phone_normalised' => $phone ? PhoneNumber::normalise($phone) : null,
            'password' => Hash::make($password),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->info("Created {$role->label()} account: {$user->email} (id {$user->id}).");

        return self::SUCCESS;
    }
}
