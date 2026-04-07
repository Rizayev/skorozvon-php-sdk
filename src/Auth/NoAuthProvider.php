<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

final class NoAuthProvider implements AuthProviderInterface
{
    public function getAuthorizationHeader(): ?string
    {
        return null;
    }

    public function handleUnauthorized(): void
    {
        // No-op.
    }
}
