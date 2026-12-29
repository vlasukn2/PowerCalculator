<?php

declare(strict_types=1);

namespace PowerCalculator\Tests\Support;

use PowerCalculator\Exception\OutOfPowerException;
use PowerCalculator\Power\PowerSource;

final class CountingPowerSource implements PowerSource
{
    public private(set) int $consumed = 0;

    public function __construct(private int $available = PHP_INT_MAX)
    {
    }

    #[\Override]
    public function consume(): void
    {
        if ($this->available === 0) {
            throw OutOfPowerException::allBatteriesDepleted(1);
        }
        --$this->available;
        ++$this->consumed;
    }

    #[\Override]
    public function remainingOperations(): int
    {
        return $this->available;
    }
}
