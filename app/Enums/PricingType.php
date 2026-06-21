<?php

declare(strict_types=1);

namespace App\Enums;

enum PricingType: string
{
    case Fixed = 'fixed';
    case StartingFrom = 'starting_from';
    case Enquiry = 'enquiry';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Fixed price',
            self::StartingFrom => 'Starting from',
            self::Enquiry => 'Price on enquiry',
        };
    }

    public function hasPrice(): bool
    {
        return $this !== self::Enquiry;
    }
}
