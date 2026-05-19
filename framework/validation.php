<?php

namespace Framework;

class Validation {
    public static function email($value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function string($value, int $min = 1, int $max = 255): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $value = trim($value);
        $length = mb_strlen($value);

        return $length >= $min && $length <= $max;
    }

    public static function password($value): bool
    {
        return is_string($value) && mb_strlen($value) >= 8;
    }
}
