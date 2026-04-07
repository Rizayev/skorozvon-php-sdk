<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Auth;

use PHPUnit\Framework\TestCase;
use Skorozvon\Auth\BearerOAuthAuthenticator;
use Skorozvon\Auth\OAuthCredentials;
use Skorozvon\Config\ClientConfig;
use Skorozvon\Http\HttpResponse;
use Skorozvon\Tests\Support\FakeHttpClient;

final class BearerOAuthAuthenticatorTest extends TestCase
{
    public function testItRequestsTokenOnceAndReusesUntilExpiration(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(
                status: 200,
                body: json_encode([
                    'access_token' => 'access-1',
                    'refresh_token' => 'refresh-1',
                    'expires_in' => 3600,
                ], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
        ]);

        $auth = new BearerOAuthAuthenticator(
            credentials: new OAuthCredentials('mail@example.com', 'api-key', 'client-id', 'client-secret'),
            httpClient: $http,
            config: new ClientConfig(tokenRefreshLeewaySeconds: 30),
            clock: static fn(): int => 1000,
        );

        self::assertSame('Bearer access-1', $auth->getAuthorizationHeader());
        self::assertSame('Bearer access-1', $auth->getAuthorizationHeader());
        self::assertCount(1, $http->requests());
    }

    public function testItRefreshesExpiredTokenUsingRefreshToken(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(
                status: 200,
                body: json_encode([
                    'access_token' => 'access-1',
                    'refresh_token' => 'refresh-1',
                    'expires_in' => 10,
                ], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
            new HttpResponse(
                status: 200,
                body: json_encode([
                    'access_token' => 'access-2',
                    'refresh_token' => 'refresh-2',
                    'expires_in' => 3600,
                ], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
        ]);

        $now = 1000;

        $auth = new BearerOAuthAuthenticator(
            credentials: new OAuthCredentials('mail@example.com', 'api-key', 'client-id', 'client-secret'),
            httpClient: $http,
            config: new ClientConfig(tokenRefreshLeewaySeconds: 0),
            clock: static function () use (&$now): int {
                return $now;
            },
        );

        self::assertSame('Bearer access-1', $auth->getAuthorizationHeader());

        $now = 1015;
        self::assertSame('Bearer access-2', $auth->getAuthorizationHeader());

        self::assertCount(2, $http->requests());
    }
}
