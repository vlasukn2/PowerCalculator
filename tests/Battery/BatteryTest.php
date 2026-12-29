<?php

declare(strict_types=1);

namespace PowerCalculator\Tests\Battery;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use PowerCalculator\Battery\AbstractBattery;
use PowerCalculator\Battery\BatteryAA;
use PowerCalculator\Battery\BatteryAAA;
use PowerCalculator\Exception\BatteryDepletedException;

#[CoversClass(AbstractBattery::class)]
#[CoversClass(BatteryDepletedException::class)]
final class BatteryTest extends TestCase
{
    public function testDrainingDepletedBatteryFails(): void
    {
        $this->expectException(BatteryDepletedException::class);
        new BatteryAAA(49)->drain(); // needs 50 per operation
    }

    public function testRejectsChargeAboveCapacity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BatteryAA(101);
    }

    public function testNewBatteryTypeNeedsOnlyConstants(): void
    {
        $batteryD = new class () extends AbstractBattery {
            protected const int CAPACITY = 400;
            protected const int OPERATION_COST = 20;
        };

        self::assertSame(400, $batteryD->charge);
        self::assertSame(20, $batteryD->remainingOperations());
    }
}
