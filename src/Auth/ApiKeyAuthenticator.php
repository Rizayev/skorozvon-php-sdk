<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

final readonly class ApiKeyAuthenticator implements AuthProviderInterface
{
    public function __construct(
        private string $apiKey,
    ) {}

    public function getAuthorizationHeader(): ?string
    {
        return 'Key ' . $this->apiKey;
    }

    public function handleUnauthorized(): void
    {
        // No rotating logic for permanent key auth.
    }
}
