<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Support;

use Skorozvon\Auth\AccessTokenProviderInterface;

final readonly class StaticAccessTokenProvider implements AccessTokenProviderInterface
{
    public function __construct(
        private string $token,
    ) {}

    public function getAccessToken(): string
    {
        return $this->token;
    }
}
