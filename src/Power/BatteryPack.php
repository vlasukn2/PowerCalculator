<?php

declare(strict_types=1);

namespace PowerCalculator\Power;

use OutOfRangeException;
use PowerCalculator\Battery\Battery;
use PowerCalculator\Exception\OutOfPowerException;

/** Holds batteries of any types and drains them in insertion order. */
final class BatteryPack implements PowerSource
{
    /** @var list<Battery> */
    private array $batteries = [];

    public function __construct(Battery ...$batteries)
    {
        array_walk($batteries, $this->insert(...));
    }

    public function insert(Battery $battery): void
    {
        $this->batteries[] = $battery;
    }

    /** @return Battery the battery that was taken out */
    public function replace(int $slot, Battery $battery): Battery
    {
        $old = $this->batteries[$slot] ?? throw new OutOfRangeException("Slot {$slot} is empty.");
        $this->batteries[$slot] = $battery;

        return $old;
    }

    /**
     * Takes out batteries that cannot power another operation.
     *
     * @return list<Battery> the removed batteries
     */
    public function ejectDepleted(): array
    {
        $depleted = array_values(array_filter($this->batteries, static fn (Battery $b): bool => !$b->canPowerOperation()));
        $this->batteries = array_values(array_filter($this->batteries, static fn (Battery $b): bool => $b->canPowerOperation()));

        return $depleted;
    }

    #[\Override]
    public function consume(): void
    {
        if ($this->batteries === []) {
            throw OutOfPowerException::noBatteries();
        }
        $battery = array_find($this->batteries, static fn (Battery $b): bool => $b->canPowerOperation())
            ?? throw OutOfPowerException::allBatteriesDepleted(count($this->batteries));

        $battery->drain();
    }

    #[\Override]
    public function remainingOperations(): int
    {
        return array_sum(array_map(static fn (Battery $b): int => $b->remainingOperations(), $this->batteries));
    }
}
