<?php

declare(strict_types=1);

namespace App\Enums;

enum VehicleType: string
{
    case Car = 'car';
    case Suv = 'suv';
    case Van = 'van';
    case Pickup = 'pickup';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Car => 'Car',
            self::Suv => 'SUV',
            self::Van => 'Van',
            self::Pickup => 'Pickup',
            self::Other => 'Other',
        };
    }

    /** @return array<string, string> value => label, for select inputs. */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
