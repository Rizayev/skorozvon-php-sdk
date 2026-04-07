<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\Module\WebhooksApi;
use Skorozvon\Strict\Support\Decoder;
use Skorozvon\Strict\Type\Webhook\CallProjectCaseFailedWebhook;
use Skorozvon\Strict\Type\Webhook\CallResultWebhook;
use Skorozvon\Strict\Type\Webhook\FormResponseWebhook;
use Skorozvon\Webhook\WebhookEvent;
use Skorozvon\Webhook\WebhookType;

final readonly class WebhooksStrictApi
{
    public function __construct(
        private WebhooksApi $api,
    ) {}

    /** @param array<string, mixed>|string $payload
     *  @param array<string, string|array<string>> $headers */
    public function parseCallResult(array|string $payload, array $headers = []): CallResultWebhook
    {
        $event = $this->parseTyped($payload, $headers, WebhookType::CallResult);

        $lead = isset($event->payload['lead']) && is_array($event->payload['lead']) ? $event->payload['lead'] : [];
        $call = isset($event->payload['call']) && is_array($event->payload['call']) ? $event->payload['call'] : [];

        return new CallResultWebhook(
            idempotencyKey: $event->idempotencyKey,
            leadId: Decoder::requireInt($lead, 'id', 'webhook.call_result.lead'),
            callId: Decoder::optionalInt($call, 'id'),
            payload: $event->payload,
        );
    }

    /** @param array<string, mixed>|string $payload
     *  @param array<string, string|array<string>> $headers */
    public function parseFormResponse(array|string $payload, array $headers = []): FormResponseWebhook
    {
        $event = $this->parseTyped($payload, $headers, WebhookType::FormResponse);

        $lead = isset($event->payload['lead']) && is_array($event->payload['lead']) ? $event->payload['lead'] : [];
        $call = isset($event->payload['call']) && is_array($event->payload['call']) ? $event->payload['call'] : [];

        return new FormResponseWebhook(
            idempotencyKey: $event->idempotencyKey,
            leadId: Decoder::requireInt($lead, 'id', 'webhook.form_response.lead'),
            callId: Decoder::optionalInt($call, 'id'),
            payload: $event->payload,
        );
    }

    /** @param array<string, mixed>|string $payload
     *  @param array<string, string|array<string>> $headers */
    public function parseCallProjectCaseFailed(array|string $payload, array $headers = []): CallProjectCaseFailedWebhook
    {
        $event = $this->parseTyped($payload, $headers, WebhookType::CallProjectCaseFailed);

        $lead = isset($event->payload['lead']) && is_array($event->payload['lead']) ? $event->payload['lead'] : [];
        $project = isset($event->payload['call_project']) && is_array($event->payload['call_project']) ? $event->payload['call_project'] : [];

        return new CallProjectCaseFailedWebhook(
            idempotencyKey: $event->idempotencyKey,
            leadId: Decoder::requireInt($lead, 'id', 'webhook.call_project_case_failed.lead'),
            callProjectId: Decoder::optionalInt($project, 'id') ?? Decoder::optionalInt($event->payload, 'call_project_id'),
            payload: $event->payload,
        );
    }

    /** @param array<string, mixed>|string $payload
     *  @param array<string, string|array<string>> $headers */
    private function parseTyped(array|string $payload, array $headers, WebhookType $expectedType): WebhookEvent
    {
        $event = $this->api->parse($payload, $headers);
        $this->api->validate($event);

        if ($event->type !== $expectedType) {
            throw new \InvalidArgumentException('Expected webhook type ' . $expectedType->value . ', got ' . $event->type->value);
        }

        return $event;
    }
}
