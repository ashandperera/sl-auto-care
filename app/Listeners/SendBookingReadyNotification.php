<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\BookingStatus;
use App\Events\BookingStatusChanged;
use App\Services\Notification\CustomerNotifier;

class SendBookingReadyNotification
{
    public function __construct(private readonly CustomerNotifier $notifier) {}

    public function handle(BookingStatusChanged $event): void
    {
        if ($event->to === BookingStatus::CompletedReady) {
            $this->notifier->notifyCompletedReady($event->booking);
        }
    }
}
