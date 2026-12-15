<?php

namespace Tests\Unit;

use App\Support\ContainerNumber;
use PHPUnit\Framework\TestCase;

class ContainerNumberTest extends TestCase
{
    public function test_valid_numbers_pass(): void
    {
        $this->assertTrue(ContainerNumber::isValid('CSQU3054383'));
        $this->assertTrue(ContainerNumber::isValid('csqu 305438-3'));
    }

    public function test_wrong_check_digit_fails(): void
    {
        $this->assertFalse(ContainerNumber::isValid('CSQU3054384'));
        $this->assertSame(3, ContainerNumber::checkDigit('CSQU305438'));
    }

    public function test_bad_format_fails(): void
    {
        $this->assertFalse(ContainerNumber::isValid('CSQ3054383'));
        $this->assertFalse(ContainerNumber::isValid('CSQX3054383'));
    }
}
