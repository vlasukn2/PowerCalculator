<?php

declare(strict_types=1);

namespace PowerCalculator\Battery;

use PowerCalculator\Exception\BatteryDepletedException;

interface Battery
{
    public int $charge { get; }

    public function canPowerOperation(): bool;

    public function remainingOperations(): int;

    /** @throws BatteryDepletedException */
    public function drain(): void;
}
