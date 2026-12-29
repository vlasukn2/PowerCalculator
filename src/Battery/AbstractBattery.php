<?php

declare(strict_types=1);

namespace PowerCalculator\Battery;

use InvalidArgumentException;
use PowerCalculator\Exception\BatteryDepletedException;

/**
 * Template for battery types. A new type only declares its constants:
 *
 *     final class BatteryD extends AbstractBattery
 *     {
 *         protected const int CAPACITY = 400;
 *         protected const int OPERATION_COST = 20;
 *     }
 */
abstract class AbstractBattery implements Battery
{
    protected const int CAPACITY = 100;

    protected const int OPERATION_COST = self::CAPACITY;

    /** PHP 8.4 asymmetric visibility: public read, private write. */
    public private(set) int $charge;

    /** @param int|null $charge initial charge; null means fully charged */
    public function __construct(?int $charge = null)
    {
        $charge ??= static::CAPACITY;
        if ($charge < 0 || $charge > static::CAPACITY) {
            throw new InvalidArgumentException(sprintf('Charge must be within 0..%d, got %d.', static::CAPACITY, $charge));
        }
        $this->charge = $charge;
    }

    #[\Override]
    public function canPowerOperation(): bool
    {
        return $this->charge >= static::OPERATION_COST;
    }

    #[\Override]
    public function remainingOperations(): int
    {
        return intdiv($this->charge, static::OPERATION_COST);
    }

    #[\Override]
    public function drain(): void
    {
        if (!$this->canPowerOperation()) {
            throw BatteryDepletedException::for($this);
        }
        $this->charge -= static::OPERATION_COST;
    }
}
