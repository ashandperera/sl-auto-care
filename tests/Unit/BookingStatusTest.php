<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\BookingStatus;
use PHPUnit\Framework\TestCase;

class BookingStatusTest extends TestCase
{
    public function test_valid_transitions_are_allowed(): void
    {
        $this->assertTrue(BookingStatus::Requested->canTransitionTo(BookingStatus::Approved));
        $this->assertTrue(BookingStatus::Approved->canTransitionTo(BookingStatus::CustomerArrived));
        $this->assertTrue(BookingStatus::InProgress->canTransitionTo(BookingStatus::CompletedReady));
        $this->assertTrue(BookingStatus::CompletedReady->canTransitionTo(BookingStatus::CollectedClosed));
    }

    public function test_invalid_transitions_are_rejected(): void
    {
        $this->assertFalse(BookingStatus::Requested->canTransitionTo(BookingStatus::CompletedReady));
        $this->assertFalse(BookingStatus::CollectedClosed->canTransitionTo(BookingStatus::Requested));
        $this->assertFalse(BookingStatus::Cancelled->canTransitionTo(BookingStatus::Approved));
    }

    public function test_completed_service_detection(): void
    {
        $this->assertTrue(BookingStatus::CompletedReady->isCompletedService());
        $this->assertTrue(BookingStatus::CollectedClosed->isCompletedService());
        $this->assertFalse(BookingStatus::Cancelled->isCompletedService());
        $this->assertFalse(BookingStatus::NoShow->isCompletedService());
    }
}
