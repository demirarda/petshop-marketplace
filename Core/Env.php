<?php

namespace Core;

class Env
{
    private static $loaded = false;
    private static $values = [];

    /**
     * Load environment variables from .env file(s)
     */
    public static function load(string $path): void
    {
        if (self::$loaded) {
            return;
        }

        if (!is_readable($path)) {
            self::$loaded = true;
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);

            // Skip comments
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            // Split key/value
            if (!str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = self::stripQuotes(trim($value));

            self::$values[$key] = $value;
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        self::$loaded = true;
    }

    /**
     * Get environment variable
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, self::$values)) {
            return self::castValue(self::$values[$key]);
        }

        if (isset($_ENV[$key])) {
            return self::castValue($_ENV[$key]);
        }

        $value = getenv($key);
        if ($value !== false) {
            return self::castValue($value);
        }

        return $default;
    }

    /**
     * Normalize boolean/null literals
     */
    private static function castValue(string $value): mixed
    {
        $lower = strtolower($value);
        return match ($lower) {
            'true', '(true)', 'on', '(on)', 'yes', '(yes)' => true,
            'false', '(false)', 'off', '(off)', 'no', '(no)' => false,
            'null', '(null)' => null,
            default => $value,
        };
    }

    /**
     * Remove wrapping quotes
     */
    private static function stripQuotes(string $value): string
    {
        if ($value === '') {
            return $value;
        }

        if (
            ($value[0] === '"' && substr($value, -1) === '"') ||
            ($value[0] === "'" && substr($value, -1) === "'")
        ) {
            return substr($value, 1, -1);
        }

        return $value;
    }
}

