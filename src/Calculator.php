<?php

declare(strict_types=1);

namespace PowerCalculator;

use PowerCalculator\Exception\InvalidOperandException;
use PowerCalculator\Exception\OutOfPowerException;
use PowerCalculator\Power\PowerSource;

/**
 * Every operation costs one unit of power.
 */
final readonly class Calculator
{
    public function __construct(private PowerSource $power)
    {
    }

    /**
     * @throws InvalidOperandException on integer overflow
     * @throws OutOfPowerException
     */
    public function multiply(int $a, int $b): int
    {
        $result = $a * $b;
        // PHP silently turns an overflowing int into float; PHPStan types int * int as int.
        // @phpstan-ignore function.alreadyNarrowedType
        if (!is_int($result)) {
            throw InvalidOperandException::overflow($a, $b);
        }
        $this->power->consume();

        return $result;
    }

    /**
     * @return int|float int when the division is exact (10 / 5 = 2), float otherwise
     *
     * @throws InvalidOperandException on division by zero
     * @throws OutOfPowerException
     */
    public function divide(int $a, int $b): int|float
    {
        if ($b === 0) {
            throw InvalidOperandException::divisionByZero();
        }
        $this->power->consume();

        return $a / $b;
    }

    public function remainingOperations(): int
    {
        return $this->power->remainingOperations();
    }
}
