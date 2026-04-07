<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Support;

final class Decoder
{
    /**
     * @param array<string, mixed> $data
     */
    public static function requireInt(array $data, string $key, string $path): int
    {
        if (!array_key_exists($key, $data)) {
            throw StrictDecodingException::missing($path . '.' . $key);
        }

        $value = $data[$key];
        if (is_int($value)) {
            return $value;
        }
        if (is_numeric($value)) {
            return (int) $value;
        }

        throw StrictDecodingException::invalidType($path . '.' . $key, 'int', $value);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function optionalInt(array $data, string $key): ?int
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        $value = $data[$key];
        if (is_int($value)) {
            return $value;
        }
        if (is_numeric($value)) {
            return (int) $value;
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function requireString(array $data, string $key, string $path): string
    {
        if (!array_key_exists($key, $data)) {
            throw StrictDecodingException::missing($path . '.' . $key);
        }

        $value = $data[$key];
        if (is_string($value)) {
            return $value;
        }
        if (is_numeric($value) || is_bool($value)) {
            return (string) $value;
        }

        throw StrictDecodingException::invalidType($path . '.' . $key, 'string', $value);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function optionalString(array $data, string $key): ?string
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        $value = $data[$key];
        if (is_string($value)) {
            return $value;
        }
        if (is_numeric($value) || is_bool($value)) {
            return (string) $value;
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function optionalBool(array $data, string $key): ?bool
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        $value = $data[$key];
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value)) {
            return $value === 1;
        }
        if (is_string($value)) {
            $lower = strtolower($value);
            if (in_array($lower, ['true', '1', 'yes'], true)) {
                return true;
            }
            if (in_array($lower, ['false', '0', 'no'], true)) {
                return false;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function requireArray(array $data, string $key, string $path): array
    {
        if (!array_key_exists($key, $data)) {
            throw StrictDecodingException::missing($path . '.' . $key);
        }

        $value = $data[$key];
        if (!is_array($value)) {
            throw StrictDecodingException::invalidType($path . '.' . $key, 'array', $value);
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     * @return list<string>
     */
    public static function optionalStringList(array $data, string $key): array
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return [];
        }

        $value = $data[$key];
        if (is_string($value)) {
            if ($value === '') {
                return [];
            }

            return [$value];
        }

        if (!is_array($value)) {
            return [];
        }

        $result = [];
        foreach ($value as $item) {
            if (is_string($item) || is_numeric($item) || is_bool($item)) {
                $result[] = (string) $item;
            }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function optionalFloat(array $data, string $key): ?float
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        $value = $data[$key];
        if (is_float($value) || is_int($value)) {
            return (float) $value;
        }
        if (is_string($value) && is_numeric($value)) {
            return (float) $value;
        }

        return null;
    }
}
