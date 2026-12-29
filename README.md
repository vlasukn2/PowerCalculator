# Power Calculator

A calculator with two operations (`multiply`, `divide`) that runs on batteries.
Every operation costs energy. Batteries can be replaced, and a new battery type is a few lines of code.

## Adding a battery type

```php
final class BatteryD extends AbstractBattery
{
    protected const int CAPACITY = 400;
    protected const int OPERATION_COST = 20;   // 20 operations
}

$pack->insert(new BatteryD());
```

## Run

All commands are composer scripts. They run inside the php container; `--no-deps` skips mysql/nginx:

```bash
docker compose run --rm --no-deps php composer install
docker compose run --rm --no-deps php composer demo    # php public/index.php
docker compose run --rm --no-deps php composer test    # PHPUnit
docker compose run --rm --no-deps php composer stan    # PHPStan (level max)
docker compose run --rm --no-deps php composer check   # stan + test
```

With PHP 8.5+ installed locally, drop the `docker compose run …` prefix.

Or open http://localhost after `docker compose up`.
