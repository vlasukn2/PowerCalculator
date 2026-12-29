<?php

declare(strict_types=1);

namespace PowerCalculator\Exception;

use LogicException;
use PowerCalculator\Battery\Battery;

final class BatteryDepletedException extends LogicException implements CalculatorException
{
    public static function for(Battery $battery): self
    {
        return new self(sprintf('%s has not enough charge (%d) for an operation.', $battery::class, $battery->charge));
    }
}
