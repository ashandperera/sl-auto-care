<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Money;
use Tests\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_formats_minor_units(): void
    {
        $money = new Money(1250000, 'LKR');
        $this->assertSame('LKR 12,500.00', $money->format());
        $this->assertSame('12,500.00', $money->format(withSymbol: false));
    }

    public function test_it_builds_from_major_amount(): void
    {
        $money = Money::fromMajor(12500, 'LKR');
        $this->assertSame(1250000, $money->amountMinor);
    }

    public function test_zero_detection(): void
    {
        $this->assertTrue((new Money(0))->isZero());
        $this->assertFalse((new Money(1))->isZero());
    }
}
