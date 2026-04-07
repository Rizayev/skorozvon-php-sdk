<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Support;

use Skorozvon\Config\ClientConfig;
use Skorozvon\Http\HttpTransport;

final class TestTransportFactory
{
    public static function create(FakeHttpClient $http): HttpTransport
    {
        return new HttpTransport(
            config: new ClientConfig(baseUrl: 'https://api.skorozvon.ru', maxRetries: 0, retryBaseDelayMs: 0),
            httpClient: $http,
            oauthAuthProvider: new StaticAuthProvider('Bearer oauth-token'),
            apiKeyAuthProvider: new StaticAuthProvider('Key api-key-token'),
            noAuthProvider: new StaticAuthProvider(null),
        );
    }
}
