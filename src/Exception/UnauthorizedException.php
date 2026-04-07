<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class UnauthorizedException extends ApiException
{
    public static function fromBody(mixed $body = null): self
    {
        return new self('Unauthorized request.', 401, $body);
    }
}
