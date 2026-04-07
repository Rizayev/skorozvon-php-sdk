<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Support;

use RuntimeException;

final class StrictDecodingException extends RuntimeException
{
    public static function missing(string $path): self
    {
        return new self('Missing required field: ' . $path);
    }

    public static function invalidType(string $path, string $expected, mixed $actual): self
    {
        $type = get_debug_type($actual);

        return new self(sprintf('Invalid type at %s. Expected %s, got %s.', $path, $expected, $type));
    }
}
