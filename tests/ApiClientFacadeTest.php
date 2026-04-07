<?php

declare(strict_types=1);

namespace Skorozvon\Tests;

use PHPUnit\Framework\TestCase;
use Skorozvon\ApiClient;
use Skorozvon\Auth\AuthMode;
use Skorozvon\Auth\OAuthCredentials;
use Skorozvon\Config\ClientConfig;
use Skorozvon\Http\HttpResponse;
use Skorozvon\Tests\Support\FakeHttpClient;

final class ApiClientFacadeTest extends TestCase
{
    public function testFacadeModulesAndRawRequestWork(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(200, json_encode(['access_token' => 't', 'refresh_token' => 'r', 'expires_in' => 3600], JSON_THROW_ON_ERROR), ['content-type' => 'application/json']),
            new HttpResponse(200, '{"data":[]}', ['content-type' => 'application/json']),
            new HttpResponse(200, '{"data":[]}', ['content-type' => 'application/json']),
        ]);

        $client = ApiClient::withOAuthAndApiKey(
            credentials: new OAuthCredentials('u@example.com', 'api-key', 'client-id', 'client-secret'),
            apiKey: 'report-key',
            config: new ClientConfig(baseUrl: 'https://api.skorozvon.ru'),
            httpClient: $http,
        );

        self::assertNotNull($client->auth());
        self::assertNotNull($client->account());
        self::assertNotNull($client->users());
        self::assertNotNull($client->userGroups());
        self::assertNotNull($client->leads());
        self::assertNotNull($client->calls());
        self::assertNotNull($client->customFields());
        self::assertNotNull($client->scenarios());
        self::assertNotNull($client->scenarioResults());
        self::assertNotNull($client->callProjects());
        self::assertNotNull($client->reports());
        self::assertNotNull($client->webhooks());
        self::assertNotNull($client->strict());

        self::assertSame('t', $client->auth()->accessToken());

        $response = $client->rawRequest('GET', '/api/v2/leads', authMode: AuthMode::OAuth);
        self::assertSame(200, $response->status);
    }
}
