<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

final readonly class OAuthToken
{
    public function __construct(
        public string $accessToken,
        public ?string $refreshToken,
        public int $expiresAtUnix,
        public string $tokenType = 'Bearer',
    ) {}

    public function isExpiringSoon(int $nowUnix, int $leewaySeconds): bool
    {
        return ($this->expiresAtUnix - $leewaySeconds) <= $nowUnix;
    }
}
