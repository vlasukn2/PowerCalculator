<?php

declare(strict_types=1);

namespace PowerCalculator\Exception;

use Throwable;

/** Marker for every exception thrown by this project: callers can catch one type. */
interface CalculatorException extends Throwable
{
}
