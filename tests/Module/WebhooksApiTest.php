<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Module;

use PHPUnit\Framework\TestCase;
use Skorozvon\Exception\WebhookValidationException;
use Skorozvon\Module\WebhooksApi;
use Skorozvon\Webhook\InMemoryWebhookIdempotencyStore;
use Skorozvon\Webhook\WebhookType;

final class WebhooksApiTest extends TestCase
{
    public function testParseValidateAndDeduplicateWebhook(): void
    {
        $api = new WebhooksApi();
        $store = new InMemoryWebhookIdempotencyStore();

        $event = $api->parse([
            'type' => 'call_result',
            'lead' => ['id' => 12],
            'call' => ['id' => 100],
        ], ['Idempotency-Key' => 'evt-1']);

        self::assertSame(WebhookType::CallResult, $event->type);
        self::assertSame('evt-1', $event->idempotencyKey);

        $api->validate($event);
        self::assertFalse($api->isDuplicate($event, $store));
        self::assertTrue($api->isDuplicate($event, $store));
    }

    public function testValidateFailsForMissingRequiredFields(): void
    {
        $api = new WebhooksApi();
        $event = $api->parse([
            'type' => 'call_project_case_failed',
            'lead' => ['id' => 1],
        ]);

        $this->expectException(WebhookValidationException::class);
        $api->validate($event);
    }
}
