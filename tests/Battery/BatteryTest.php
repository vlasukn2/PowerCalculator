<?php

declare(strict_types=1);

namespace PowerCalculator\Tests\Battery;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PowerCalculator\Battery\AbstractBattery;
use PowerCalculator\Battery\Battery;
use PowerCalculator\Battery\BatteryAA;
use PowerCalculator\Battery\BatteryAAA;
use PowerCalculator\Exception\BatteryDepletedException;

#[CoversClass(AbstractBattery::class)]
#[CoversClass(BatteryAA::class)]
#[CoversClass(BatteryAAA::class)]
#[CoversClass(BatteryDepletedException::class)]
final class BatteryTest extends TestCase
{
    /** @return iterable<string, array{Battery, int}> */
    public static function batteries(): iterable
    {
        yield 'AA' => [new BatteryAA(), 4];
        yield 'AAA' => [new BatteryAAA(), 2];
        yield 'AA half charged' => [new BatteryAA(50), 2];
        yield 'AAA not enough for one operation' => [new BatteryAAA(49), 0];
    }

    #[DataProvider('batteries')]
    public function testPowersExpectedNumberOfOperations(Battery $battery, int $operations): void
    {
        self::assertSame($operations, $battery->remainingOperations());

        for ($i = 0; $i < $operations; ++$i) {
            self::assertTrue($battery->canPowerOperation());
            $battery->drain();
        }

        self::assertFalse($battery->canPowerOperation());
        self::assertSame(0, $battery->remainingOperations());
    }

    public function testDrainingDepletedBatteryIsAProgrammingError(): void
    {
        $battery = new BatteryAAA(0);

        $this->expectException(BatteryDepletedException::class);
        $battery->drain();
    }

    public function testRejectsChargeOutsideCapacity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BatteryAA(101);
    }

    public function testChargeIsReadOnlyFromOutside(): void
    {
        $battery = new BatteryAA();

        $this->expectException(\Error::class);
        $this->expectExceptionMessageMatches('/Cannot modify private\(set\) property/');
        // @phpstan-ignore assign.propertyPrivateSet (this is exactly what we test)
        $battery->charge = 1_000;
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
