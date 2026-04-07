<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

use RuntimeException;

class ApiException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $httpStatus = 0,
        public readonly mixed $responseBody = null,
    ) {
        parent::__construct($message, $httpStatus);
    }
}
