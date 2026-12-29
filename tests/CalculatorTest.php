<?php

declare(strict_types=1);

namespace PowerCalculator\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use PowerCalculator\Calculator;
use PowerCalculator\Exception\InvalidOperandException;
use PowerCalculator\Exception\OutOfPowerException;
use PowerCalculator\Tests\Support\CountingPowerSource;

#[CoversClass(Calculator::class)]
#[CoversClass(InvalidOperandException::class)]
final class CalculatorTest extends TestCase
{
    public function testEachOperationConsumesOneUnit(): void
    {
        $power = new CountingPowerSource();
        $calculator = new Calculator($power);

        self::assertSame(200, $calculator->multiply(10, 20));
        self::assertSame(2, $calculator->divide(10, 5));
        self::assertEqualsWithDelta(3.3333, $calculator->divide(10, 3), 0.0001);
        self::assertSame(3, $power->consumed);
    }

    public function testDivisionByZeroDoesNotConsumePower(): void
    {
        $power = new CountingPowerSource();

        try {
            new Calculator($power)->divide(10, 0);
            self::fail('Expected InvalidOperandException');
        } catch (InvalidOperandException) {
            self::assertSame(0, $power->consumed);
        }
    }

    public function testOverflowIsRejectedWithoutConsumingPower(): void
    {
        $power = new CountingPowerSource();

        try {
            new Calculator($power)->multiply(PHP_INT_MAX, 2);
            self::fail('Expected InvalidOperandException');
        } catch (InvalidOperandException) {
            self::assertSame(0, $power->consumed);
        }
    }

    public function testFailsWhenOutOfPower(): void
    {
        $this->expectException(OutOfPowerException::class);
        new Calculator(new CountingPowerSource(available: 0))->multiply(2, 2);
    }
}
