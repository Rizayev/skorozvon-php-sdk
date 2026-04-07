<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class ValidationException extends ApiException
{
    public function __construct(
        string $message = 'Validation failed.',
        int $httpStatus = 422,
        public readonly mixed $errors = null,
    ) {
        parent::__construct($message, $httpStatus, $errors);
    }
}
