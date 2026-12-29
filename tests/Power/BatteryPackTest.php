<?php

declare(strict_types=1);

namespace PowerCalculator\Tests\Power;

use OutOfRangeException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use PowerCalculator\Battery\BatteryAA;
use PowerCalculator\Battery\BatteryAAA;
use PowerCalculator\Exception\OutOfPowerException;
use PowerCalculator\Power\BatteryPack;

#[CoversClass(BatteryPack::class)]
#[CoversClass(OutOfPowerException::class)]
final class BatteryPackTest extends TestCase
{
    public function testDrainsBatteriesInInsertionOrder(): void
    {
        $aa = new BatteryAA();
        $aaa = new BatteryAAA();
        $pack = new BatteryPack($aa, $aaa);

        for ($i = 0; $i < 4; ++$i) {
            $pack->consume();
        }
        self::assertSame(0, $aa->charge);
        self::assertSame(100, $aaa->charge);

        $pack->consume();
        self::assertSame(50, $aaa->charge);
        self::assertSame(1, $pack->remainingOperations());
    }

    public function testThrowsWhenAllBatteriesAreDepleted(): void
    {
        $pack = new BatteryPack(new BatteryAAA(50));
        $pack->consume();

        $this->expectExceptionObject(OutOfPowerException::allBatteriesDepleted(1));
        $pack->consume();
    }

    public function testThrowsWhenEmpty(): void
    {
        $this->expectExceptionObject(OutOfPowerException::noBatteries());
        new BatteryPack()->consume();
    }

    public function testEjectDepletedKeepsChargedBatteries(): void
    {
        $depleted = new BatteryAA(0);
        $charged = new BatteryAAA();
        $pack = new BatteryPack($depleted, $charged);

        self::assertSame([$depleted], $pack->ejectDepleted());
        self::assertSame([], $pack->ejectDepleted(), 'depleted battery is already out');
        self::assertSame(2, $pack->remainingOperations(), 'charged AAA stays in');

        $pack->insert(new BatteryAA());
        self::assertSame(2 + 4, $pack->remainingOperations());
    }

    public function testReplaceSlotReturnsOldBattery(): void
    {
        $old = new BatteryAA(0);
        $pack = new BatteryPack($old);

        self::assertSame($old, $pack->replace(0, new BatteryAAA()));
        self::assertSame(2, $pack->remainingOperations());
    }

    public function testReplaceEmptySlotFails(): void
    {
        $this->expectException(OutOfRangeException::class);
        new BatteryPack()->replace(3, new BatteryAA());
    }
}
