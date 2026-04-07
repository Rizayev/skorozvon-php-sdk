<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class RateLimitException extends ApiException
{
    public function __construct(
        string $message = 'Rate limit exceeded.',
        int $httpStatus = 429,
        mixed $responseBody = null,
        public readonly ?int $retryAfterSeconds = null,
    ) {
        parent::__construct($message, $httpStatus, $responseBody);
    }
}
