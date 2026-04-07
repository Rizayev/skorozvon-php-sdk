<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

interface AuthProviderInterface
{
    public function getAuthorizationHeader(): ?string;

    public function handleUnauthorized(): void;
}
