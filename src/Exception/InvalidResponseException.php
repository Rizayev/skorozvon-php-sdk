<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class InvalidResponseException extends ApiException
{
    public static function becauseJsonDecodingFailed(string $rawBody): self
    {
        return new self('Invalid JSON response from API.', 0, $rawBody);
    }
}
