<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class ConnectionException extends ApiException
{
    public static function fromCurlError(string $error): self
    {
        return new self('Connection error: ' . $error, 0, null);
    }
}
