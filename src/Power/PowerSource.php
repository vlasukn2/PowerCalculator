<?php

declare(strict_types=1);

namespace PowerCalculator\Power;

use PowerCalculator\Exception\OutOfPowerException;

/**
 * What the calculator depends on. It doesn't know about batteries, so a pack,
 * a single cell, a solar panel or a test double can be plugged in.
 */
interface PowerSource
{
    /** @throws OutOfPowerException */
    public function consume(): void;

    public function remainingOperations(): int;
}
