<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Cashier = 'cashier';
    case Admin = 'admin';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Customer',
            self::Cashier => 'Cashier',
            self::Admin => 'Admin',
            self::SuperAdmin => 'Super Admin',
        };
    }

    public function isStaff(): bool
    {
        return $this !== self::Customer;
    }

    /** Default session inactivity timeout in minutes (configurable via config/business.php). */
    public function sessionTimeoutMinutes(): int
    {
        return (int) config("business.session_timeouts.{$this->value}", 30);
    }
}
