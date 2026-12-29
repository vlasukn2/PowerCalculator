<?php

declare(strict_types=1);

use PowerCalculator\Battery\BatteryAA;
use PowerCalculator\Battery\BatteryAAA;
use PowerCalculator\Calculator;
use PowerCalculator\Exception\InvalidOperandException;
use PowerCalculator\Exception\OutOfPowerException;
use PowerCalculator\Power\BatteryPack;

require dirname(__DIR__) . '/vendor/autoload.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

// AA powers 4 operations, AAA powers 2. The 7th operation runs out of power,
// the depleted batteries are swapped for fresh ones and the operation is repeated.
$pack = new BatteryPack(new BatteryAA(), new BatteryAAA());
$calculator = new Calculator($pack);

/** @var list<array{string, Closure(): (int|float)}> $operations */
$operations = [
    ['10 * 20', static fn (): int => $calculator->multiply(10, 20)],
    ['10 / 3', static fn (): int|float => $calculator->divide(10, 3)],
    ['10 / 0', static fn (): int|float => $calculator->divide(10, 0)],
    ...array_fill(0, 5, ['10 / 5', static fn (): int|float => $calculator->divide(10, 5)]),
];

foreach ($operations as [$label, $operation]) {
    try {
        printf("%-8s = %s\n", $label, $operation());
    } catch (InvalidOperandException $e) {
        printf("%-8s ! %s (no charge used)\n", $label, $e->getMessage());
    } catch (OutOfPowerException $e) {
        printf("%-8s ! %s\n", $label, $e->getMessage());
        $removed = $pack->ejectDepleted();
        $pack->insert(new BatteryAA());
        printf("           replaced %d batteries with a fresh AA\n", count($removed));
        printf("%-8s = %s\n", $label, $operation());
    }
}

printf("\nOperations left: %d\n", $calculator->remainingOperations());
