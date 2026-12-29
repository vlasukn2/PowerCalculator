<?php

declare(strict_types=1);

namespace PowerCalculator\Exception;

use RuntimeException;

/** Recoverable: replace the batteries and repeat the operation. */
final class OutOfPowerException extends RuntimeException implements CalculatorException
{
    public static function allBatteriesDepleted(int $batteries): self
    {
        return new self(sprintf('All %d batteries are depleted, please replace them.', $batteries));
    }

    public static function noBatteries(): self
    {
        return new self('No batteries inserted.');
    }
}
