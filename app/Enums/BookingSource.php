<?php

declare(strict_types=1);

namespace App\Enums;

enum BookingSource: string
{
    case PublicWeb = 'public_web';
    case CustomerPortal = 'customer_portal';
    case CashierPhone = 'cashier_phone';
    case CashierWalkIn = 'cashier_walk_in';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::PublicWeb => 'Public Website',
            self::CustomerPortal => 'Customer Portal',
            self::CashierPhone => 'Cashier (Phone)',
            self::CashierWalkIn => 'Cashier (Walk-in)',
            self::Admin => 'Admin',
        };
    }
}
