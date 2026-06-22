<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\BookingStatus;
use RuntimeException;

class InvalidBookingTransition extends RuntimeException
{
    public static function between(BookingStatus $from, BookingStatus $to): self
    {
        return new self("Cannot move a booking from {$from->label()} to {$to->label()}.");
    }

    public static function unauthorisedRestore(): self
    {
        return new self('Restoring a cancelled or no-show booking requires an administrator.');
    }
}
