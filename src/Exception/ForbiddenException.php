<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class ForbiddenException extends ApiException
{
    public static function fromBody(mixed $body = null): self
    {
        return new self('Forbidden request.', 403, $body);
    }
}
