<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

final readonly class OAuthCredentials
{
    public function __construct(
        public string $username,
        public string $apiKey,
        public string $clientId,
        public string $clientSecret,
    ) {}
}
