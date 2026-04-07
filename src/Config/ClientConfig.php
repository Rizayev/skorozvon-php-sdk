<?php

declare(strict_types=1);

namespace Skorozvon\Config;

use InvalidArgumentException;

final class ClientConfig
{
    public readonly string $baseUrl;

    public function __construct(
        string $baseUrl = 'https://api.skorozvon.ru',
        public readonly int $timeoutSeconds = 30,
        public readonly int $connectTimeoutSeconds = 10,
        public readonly int $maxRetries = 2,
        public readonly int $retryBaseDelayMs = 250,
        public readonly int $tokenRefreshLeewaySeconds = 60,
    ) {
        $normalized = rtrim($baseUrl, '/');
        if ($normalized === '') {
            throw new InvalidArgumentException('Base URL must not be empty.');
        }

        if ($this->timeoutSeconds <= 0) {
            throw new InvalidArgumentException('Timeout must be greater than zero.');
        }

        if ($this->connectTimeoutSeconds <= 0) {
            throw new InvalidArgumentException('Connect timeout must be greater than zero.');
        }

        if ($this->maxRetries < 0) {
            throw new InvalidArgumentException('Max retries must be zero or positive.');
        }

        if ($this->retryBaseDelayMs < 0) {
            throw new InvalidArgumentException('Retry base delay must be zero or positive.');
        }

        if ($this->tokenRefreshLeewaySeconds < 0) {
            throw new InvalidArgumentException('Token leeway must be zero or positive.');
        }

        $this->baseUrl = $normalized;
    }
}
