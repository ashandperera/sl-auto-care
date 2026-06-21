<?php

declare(strict_types=1);

namespace App\Enums;

enum GalleryCategory: string
{
    case Workshop = 'workshop';
    case Exterior = 'exterior';
    case Interior = 'interior';
    case EngineBay = 'engine_bay';
    case BeforeAndAfter = 'before_and_after';
    case CompletedWork = 'completed_work';

    public function label(): string
    {
        return match ($this) {
            self::Workshop => 'Workshop',
            self::Exterior => 'Exterior',
            self::Interior => 'Interior',
            self::EngineBay => 'Engine Bay',
            self::BeforeAndAfter => 'Before & After',
            self::CompletedWork => 'Completed Work',
        };
    }
}
