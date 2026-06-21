<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    public function test_it_normalises_sri_lankan_formats_to_e164(): void
    {
        $this->assertSame('+94771234567', PhoneNumber::normalise('0771234567'));
        $this->assertSame('+94771234567', PhoneNumber::normalise('077 123 4567'));
        $this->assertSame('+94771234567', PhoneNumber::normalise('+94 77 123 4567'));
        $this->assertSame('+94771234567', PhoneNumber::normalise('94771234567'));
        $this->assertSame('+94771234567', PhoneNumber::normalise('771234567'));
    }

    public function test_spaces_and_leading_zero_do_not_affect_matching(): void
    {
        $a = PhoneNumber::normalise('077-123-4567');
        $b = PhoneNumber::normalise('0771234567');
        $this->assertSame($a, $b);
    }

    public function test_it_validates_sri_lankan_numbers(): void
    {
        $this->assertTrue(PhoneNumber::isValidSriLankan('0771234567'));
        $this->assertFalse(PhoneNumber::isValidSriLankan('12'));
        $this->assertFalse(PhoneNumber::isValidSriLankan(null));
    }

    public function test_it_masks_for_safe_logging(): void
    {
        $this->assertSame('+9477•••4567', PhoneNumber::mask('+94771234567'));
    }
}
