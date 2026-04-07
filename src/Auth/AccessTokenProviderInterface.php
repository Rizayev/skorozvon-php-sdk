<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

interface AccessTokenProviderInterface
{
    public function getAccessToken(): string;
}
