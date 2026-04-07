<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AccessTokenProviderInterface;
use Skorozvon\Exception\ConfigurationException;

final readonly class AuthApi
{
    public function __construct(
        private ?AccessTokenProviderInterface $accessTokenProvider,
    ) {}

    public function accessToken(): string
    {
        if ($this->accessTokenProvider === null) {
            throw ConfigurationException::becauseOAuthIsNotConfigured();
        }

        return $this->accessTokenProvider->getAccessToken();
    }
}
