<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Strict;

use PHPUnit\Framework\TestCase;
use Skorozvon\ApiClient;
use Skorozvon\Auth\OAuthCredentials;
use Skorozvon\Config\ClientConfig;
use Skorozvon\DTO\Request\CallsTotalReportRequest;
use Skorozvon\Http\HttpResponse;
use Skorozvon\Strict\Type\Report\CallsTotalReport;
use Skorozvon\Strict\Type\User;
use Skorozvon\Strict\Type\Webhook\CallResultWebhook;
use Skorozvon\Tests\Support\FakeHttpClient;

final class StrictLayerTest extends TestCase
{
    public function testStrictUsersListDecodesToTypedObjects(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(
                status: 200,
                body: json_encode([
                    'access_token' => 'token-1',
                    'refresh_token' => 'refresh-1',
                    'expires_in' => 3600,
                ], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
            new HttpResponse(
                status: 200,
                body: json_encode([
                    'data' => [
                        [
                            'id' => 1,
                            'account_id' => 10,
                            'email' => 'u@example.com',
                            'name' => 'User 1',
                            'role' => 'manager',
                        ],
                    ],
                    'total' => 1,
                    'length' => 10,
                    'page' => 1,
                    'total_pages' => 1,
                ], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
        ]);

        $client = ApiClient::withOAuth(
            credentials: new OAuthCredentials('u@example.com', 'api-key', 'client-id', 'client-secret'),
            config: new ClientConfig(baseUrl: 'https://api.skorozvon.ru'),
            httpClient: $http,
        );

        $result = $client->strict()->users()->list();

        self::assertCount(1, $result->items);
        self::assertInstanceOf(User::class, $result->items[0]);
        self::assertSame(1, $result->items[0]->id);
    }

    public function testStrictCallsTotalReportDecodes(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses([
            new HttpResponse(
                status: 200,
                body: json_encode([
                    'data' => [
                        [
                            'id' => 110,
                            'started_at' => '2020-05-18 13:12:30',
                            'call_type' => 'Исходящий',
                            'call_type_code' => 'outgoing',
                            'duration' => 4,
                            'recording_url' => 'https://api.skorozvon.ru/api/calls/110.mp3',
                            'user' => ['id' => 11356, 'name' => 'manager1'],
                            'organization' => ['id' => 627307, 'name' => 'Org'],
                            'lead' => ['id' => 777, 'name' => 'Lead', 'phones' => ['+79990000000']],
                            'scenario' => ['id' => 2, 'name' => 'Scenario'],
                            'scenario_result_group' => ['id' => 1, 'name' => 'Success'],
                            'call_project' => ['id' => 9, 'title' => 'Project'],
                        ],
                    ],
                    'total' => 1,
                    'length' => 1,
                    'page' => 1,
                    'total_pages' => 1,
                ], JSON_THROW_ON_ERROR),
                headers: ['content-type' => 'application/json'],
            ),
        ]);

        $client = ApiClient::withApiKey(
            apiKey: 'report-key',
            config: new ClientConfig(baseUrl: 'https://api.skorozvon.ru'),
            httpClient: $http,
        );

        $report = $client->strict()->reports()->callsTotal(
            new CallsTotalReportRequest(
                startTime: 1700000000,
                endTime: 1700003600,
            ),
        );

        self::assertInstanceOf(CallsTotalReport::class, $report);
        self::assertCount(1, $report->records);
        self::assertSame(110, $report->records[0]->id);
    }

    public function testStrictWebhookParsingReturnsTypedEvent(): void
    {
        $client = new ApiClient();

        $event = $client->strict()->webhooks()->parseCallResult([
            'type' => 'call_result',
            'lead' => ['id' => 12],
            'call' => ['id' => 100],
        ], ['Idempotency-Key' => 'evt-1']);

        self::assertInstanceOf(CallResultWebhook::class, $event);
        self::assertSame('evt-1', $event->idempotencyKey);
        self::assertSame(12, $event->leadId);
        self::assertSame(100, $event->callId);
    }
}
