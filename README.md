# Power Calculator

A calculator with two operations (`multiply`, `divide`) that runs on batteries.
Every operation costs energy. Batteries can be replaced, and a new battery type is a few lines of code.

## Structure

```
src/
├── Calculator.php              # operations; validates operands BEFORE consuming power
├── Power/
│   ├── PowerSource.php         # what the calculator depends on (port)
│   └── BatteryPack.php         # drains batteries in order; insert / replace / ejectDepleted
├── Battery/
│   ├── Battery.php             # interface with a PHP 8.4 property: int $charge { get; }
│   ├── AbstractBattery.php     # template: capacity, cost per operation, drain logic
│   ├── BatteryAA.php           # 25 per operation -> 4 operations
│   └── BatteryAAA.php          # 50 per operation -> 2 operations
└── Exception/                  # CalculatorException marker + typed exceptions
public/index.php                # demo runner: runs out of power, swaps batteries, continues
tests/                          # PHPUnit
```

## Adding a battery type

```php
final class BatteryD extends AbstractBattery
{
    protected const int CAPACITY = 400;
    protected const int OPERATION_COST = 20;   // 20 operations
}

$pack->insert(new BatteryD());
```

There are no changes to `BatteryPack` or `Calculator` (open/closed principle). `BatteryTest::testNewBatteryTypeNeedsOnlyConstants` checks this.

## Design decisions

- **Calculator → `PowerSource` interface, not a concrete pack.** Any power source (pack, single cell, test double) plugs in.
- **Failed operations are free.** Division by zero and integer overflow are rejected before any energy is consumed.
- **Typed exceptions:**
  - `OutOfPowerException` can be recovered from: replace the batteries and retry;
  - `InvalidOperandException` means bad user input;
  - `BatteryDepletedException` (a `LogicException`) means a programming error.

  All of them implement `CalculatorException`.
- **Modern PHP 8.4:**
  - asymmetric visibility (`public private(set) int $charge`);
  - interface properties;
  - `array_find()`;
  - `new Foo()->bar()` without wrapping parentheses;
  - `readonly` classes, typed class constants, `#[\Override]`, first-class callables, `throw` as an expression.

## Run

All commands are composer scripts. They run inside the php container; `--no-deps` skips mysql/nginx:

```bash
docker compose run --rm --no-deps php composer install
docker compose run --rm --no-deps php composer demo    # php public/index.php
docker compose run --rm --no-deps php composer test    # PHPUnit
docker compose run --rm --no-deps php composer stan    # PHPStan (level max)
docker compose run --rm --no-deps php composer check   # stan + test
```

With PHP 8.4+ installed locally, drop the `docker compose run …` prefix.

Or open http://localhost after `docker compose up`.
