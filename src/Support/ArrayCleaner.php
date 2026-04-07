<?php

declare(strict_types=1);

namespace Skorozvon\Support;

final class ArrayCleaner
{
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function withoutNulls(array $data): array
    {
        return array_filter($data, static fn(mixed $value): bool => $value !== null);
    }
}
