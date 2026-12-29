<?php

interface Battery
{
    public function hasCharge(): bool;

    public function act(): void;
}

abstract class BatteryBase implements Battery
{
    protected const int OPERATION_COST = 100;
    public function __construct(private int $charge = 100)
    {

    }

    public function hasCharge(): bool
    {
        return $this->charge >= static::OPERATION_COST;
    }

    public function act(): void
    {
        $this->charge -= static::OPERATION_COST;
    }
}
class BatteryAA extends BatteryBase
{
    protected const int OPERATION_COST = 25;
}

class BatteryAAA extends BatteryBase
{
    const int OPERATION_COST = 50;
}

class Pack
{
    /** @var Battery[]  */
    private array $storage = [];

    public function addBattery(Battery $battery): void
    {
        $this->storage[] = $battery;
    }

    public function deduct(): void
    {
        foreach ($this->storage as $battery) {
            if ($battery->hasCharge()) {
                $battery->act();
                return;
            }
        }

        throw new RuntimeException('Battery is empty');
    }
}

readonly class  Calculator
{
    public function __construct(private Pack $battery)
    {

    }

    public function multiply(int $arg1, int $arg2): int
    {
        $this->deduct();
        return $arg1 * $arg2;
    }

    public function divide(int $arg1, int $arg2): float|int
    {
        $this->deduct();
        if ($arg2 === 0) {
            throw new RuntimeException('Division by zero, please replace second argument');
        }
        return $arg1 / $arg2;
    }

    private function deduct(): void
    {
        $this->battery->deduct();
    }
}

$pack = new Pack();
$pack->addBattery(new BatteryAA());
$pack->addBattery(new BatteryAAA());

$calculator = new Calculator($pack);

$resultMult = $calculator->multiply(10, 20);
echo $resultMult . "\n";
$resultDiv = $calculator->divide(10, 3);
echo $resultDiv . "\n";
$resultDiv = $calculator->divide(10, 5);
echo $resultDiv . "\n";
$resultDiv = $calculator->divide(10, 5);
echo $resultDiv . "\n";
$resultDiv = $calculator->divide(10, 5);
echo $resultDiv . "\n";
$resultDiv = $calculator->divide(10, 5);
echo $resultDiv . "\n";
$resultDiv = $calculator->divide(10, 5);
echo $resultDiv . "\n";