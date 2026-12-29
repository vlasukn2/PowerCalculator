<?php

declare(strict_types=1);

namespace PowerCalculator\Tests;

use Closure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PowerCalculator\Battery\BatteryAAA;
use PowerCalculator\Calculator;
use PowerCalculator\Exception\InvalidOperandException;
use PowerCalculator\Power\BatteryPack;

#[CoversClass(Calculator::class)]
#[CoversClass(InvalidOperandException::class)]
final class CalculatorTest extends TestCase
{
    /** @return iterable<string, array{Closure(Calculator): mixed}> */
    public static function invalidOperations(): iterable
    {
        yield 'division by zero' => [static fn (Calculator $c): int|float => $c->divide(10, 0)];
        yield 'integer overflow' => [static fn (Calculator $c): int => $c->multiply(PHP_INT_MAX, 2)];
    }

    /** @param Closure(Calculator): mixed $operation */
    #[DataProvider('invalidOperations')]
    public function testRejectedOperationDoesNotConsumePower(Closure $operation): void
    {
        $calculator = new Calculator(new BatteryPack(new BatteryAAA(50))); // exactly 1 operation left

        try {
            $operation($calculator);
            self::fail('Expected InvalidOperandException');
        } catch (InvalidOperandException) {
            self::assertSame(1, $calculator->remainingOperations());
        }
    }
}
