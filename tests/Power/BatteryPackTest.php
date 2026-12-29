<?php

declare(strict_types=1);

namespace PowerCalculator\Tests\Power;

use OutOfRangeException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use PowerCalculator\Battery\BatteryAA;
use PowerCalculator\Exception\OutOfPowerException;
use PowerCalculator\Power\BatteryPack;

#[CoversClass(BatteryPack::class)]
#[CoversClass(OutOfPowerException::class)]
final class BatteryPackTest extends TestCase
{
    public function testEmptyPackIsOutOfPower(): void
    {
        $this->expectExceptionObject(OutOfPowerException::noBatteries());
        new BatteryPack()->consume();
    }

    public function testReplaceEmptySlotFails(): void
    {
        $this->expectException(OutOfRangeException::class);
        new BatteryPack(new BatteryAA())->replace(1, new BatteryAA());
    }
}
