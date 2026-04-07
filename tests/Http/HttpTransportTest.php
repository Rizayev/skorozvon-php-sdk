<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Http;

use PHPUnit\Framework\TestCase;
use Skorozvon\Auth\AuthMode;
use Skorozvon\Config\ClientConfig;
use Skorozvon\Exception\ValidationException;
use Skorozvon\Http\HttpResponse;
use Skorozvon\Http\HttpTransport;
use Skorozvon\Tests\Support\FakeHttpClient;
use Skorozvon\Tests\Support\StaticAuthProvider;

final class HttpTransportTest extends TestCase
{
    public function testItRetriesOn429AndReturnsSuccessResponse(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(
                status: 429,
                body: json_encode(['error' => 'Rate limit'], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json', 'retry-after' => '0'],
            ),
            new HttpResponse(
                status: 200,
                body: json_encode([
                    'data' => [['id' => 1]],
                    'total' => 1,
                    'length' => 1,
                    'page' => 1,
                    'total_pages' => 1,
                ], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
        ]);

        $transport = new HttpTransport(
            config: new ClientConfig(maxRetries: 1, retryBaseDelayMs: 0),
            httpClient: $http,
            oauthAuthProvider: new StaticAuthProvider('Bearer test-token'),
            apiKeyAuthProvider: new StaticAuthProvider('Key report-token'),
            noAuthProvider: new StaticAuthProvider(null),
        );

        $response = $transport->request(
            method: 'GET',
            path: '/api/v2/users',
            query: ['page' => 1, 'length' => 10],
            authMode: AuthMode::OAuth,
        );

        self::assertSame(200, $response->status);
        self::assertCount(2, $http->requests());
    }

    public function testItThrowsValidationExceptionFor422Response(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(
                status: 422,
                body: json_encode(['errors' => ['name' => ['is required']]], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
        ]);

        $transport = new HttpTransport(
            config: new ClientConfig(maxRetries: 0),
            httpClient: $http,
            oauthAuthProvider: new StaticAuthProvider('Bearer test-token'),
            apiKeyAuthProvider: new StaticAuthProvider('Key report-token'),
            noAuthProvider: new StaticAuthProvider(null),
        );

        $this->expectException(ValidationException::class);
        $transport->request(
            method: 'POST',
            path: '/api/v2/leads',
            body: ['name' => ''],
            authMode: AuthMode::OAuth,
        );
    }

    public function testItRetriesOnceAfter401ForOAuthMode(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(
                status: 401,
                body: json_encode(['error' => 'invalid_token'], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
            new HttpResponse(
                status: 200,
                body: json_encode(['data' => []], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
        ]);

        $oauthProvider = new StaticAuthProvider('Bearer stale-token');

        $transport = new HttpTransport(
            config: new ClientConfig(maxRetries: 0),
            httpClient: $http,
            oauthAuthProvider: $oauthProvider,
            apiKeyAuthProvider: new StaticAuthProvider('Key report-token'),
            noAuthProvider: new StaticAuthProvider(null),
        );

        $response = $transport->request(
            method: 'GET',
            path: '/api/v2/calls',
            authMode: AuthMode::OAuth,
        );

        self::assertSame(200, $response->status);
        self::assertSame(1, $oauthProvider->unauthorizedCalls);
        self::assertCount(2, $http->requests());
    }
}
