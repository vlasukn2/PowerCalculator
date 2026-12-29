<?php

declare(strict_types=1);

namespace PowerCalculator\Exception;

use InvalidArgumentException;

/** Thrown before any power is consumed: a rejected operation costs nothing. */
final class InvalidOperandException extends InvalidArgumentException implements CalculatorException
{
    public static function divisionByZero(): self
    {
        return new self('Division by zero, please replace the second argument.');
    }

    public static function overflow(int $a, int $b): self
    {
        return new self(sprintf('Result of %d * %d does not fit into an integer.', $a, $b));
    }
}
