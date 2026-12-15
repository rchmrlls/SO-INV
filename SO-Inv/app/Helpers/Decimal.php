<?php

declare(strict_types=1);

namespace Helpers;

final class Decimal
{
    public static function check(mixed $value, int $scale = 10, int $whole = 20): string
    {
        requireSafe(
            is_string($value) && preg_match('/^-?\d{1,' . $whole . '}(?:\.\d{1,' . $scale . '})?$/D', $value),
            'Decimal value exceeds supported precision or is missing.'
        );
        return $value;
    }

    public static function display(string $value): string
    {
        return str_contains($value, '.') ? rtrim(rtrim($value, '0'), '.') : $value;
    }
}
