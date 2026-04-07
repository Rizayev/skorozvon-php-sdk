<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Support;

use Skorozvon\Auth\AuthProviderInterface;

final class StaticAuthProvider implements AuthProviderInterface
{
    public int $unauthorizedCalls = 0;

    public function __construct(
        private readonly ?string $authorizationHeader,
    ) {}

    public function getAuthorizationHeader(): ?string
    {
        return $this->authorizationHeader;
    }

    public function handleUnauthorized(): void
    {
        $this->unauthorizedCalls++;
    }
}
