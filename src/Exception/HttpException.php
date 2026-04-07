<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class HttpException extends ApiException
{
    public static function fromStatus(int $status, mixed $body = null): self
    {
        return new self('HTTP error: ' . $status, $status, $body);
    }
}
