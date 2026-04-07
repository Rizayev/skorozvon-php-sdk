<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Exception\WebhookValidationException;
use Skorozvon\Webhook\WebhookEvent;
use Skorozvon\Webhook\WebhookIdempotencyStoreInterface;
use Skorozvon\Webhook\WebhookType;

final class WebhooksApi
{
    /**
     * @param array<string, mixed>|string $payload
     * @param array<string, string|array<string>> $headers
     */
    public function parse(array|string $payload, array $headers = []): WebhookEvent
    {
        $decoded = is_string($payload) ? $this->decodePayload($payload) : $payload;

        if (!isset($decoded['type']) || !is_string($decoded['type'])) {
            throw WebhookValidationException::becauseInvalidPayload('Missing string field "type".');
        }

        $type = WebhookType::tryFrom($decoded['type']);
        if ($type === null) {
            throw WebhookValidationException::becauseInvalidPayload('Unsupported event type: ' . $decoded['type']);
        }

        $idempotencyKey = $this->extractIdempotencyKey($headers, $decoded);

        return new WebhookEvent(
            type: $type,
            payload: $decoded,
            idempotencyKey: $idempotencyKey,
        );
    }

    public function validate(WebhookEvent $event): void
    {
        $hasLead = isset($event->payload['lead']) && is_array($event->payload['lead']);

        if (!$hasLead) {
            throw WebhookValidationException::becauseInvalidPayload('Expected "lead" object is missing.');
        }

        if ($event->type === WebhookType::CallProjectCaseFailed) {
            $hasProject = isset($event->payload['call_project']) && is_array($event->payload['call_project']);
            if (!$hasProject) {
                throw WebhookValidationException::becauseInvalidPayload('Expected "call_project" object is missing for call_project_case_failed.');
            }
        }

        if ($event->type === WebhookType::CallResult || $event->type === WebhookType::FormResponse) {
            $hasCall = isset($event->payload['call']) && is_array($event->payload['call']);
            if (!$hasCall) {
                throw WebhookValidationException::becauseInvalidPayload('Expected "call" object is missing for call-related webhook.');
            }
        }
    }

    public function isDuplicate(WebhookEvent $event, WebhookIdempotencyStoreInterface $store, int $ttlSeconds = 86400): bool
    {
        if ($event->idempotencyKey === null || $event->idempotencyKey === '') {
            return false;
        }

        $store->prune();
        if ($store->has($event->idempotencyKey)) {
            return true;
        }

        $store->put($event->idempotencyKey, $ttlSeconds);

        return false;
    }

    /**
     * @param array<string, string|array<string>> $headers
     * @param array<string, mixed> $payload
     */
    public function extractIdempotencyKey(array $headers, array $payload): ?string
    {
        $normalized = [];
        foreach ($headers as $key => $value) {
            $normalized[strtolower($key)] = is_array($value) ? (string) reset($value) : $value;
        }

        foreach (['idempotency-key', 'x-idempotency-key'] as $headerName) {
            if (isset($normalized[$headerName]) && trim($normalized[$headerName]) !== '') {
                return trim($normalized[$headerName]);
            }
        }

        if (isset($payload['idempotency_key']) && is_string($payload['idempotency_key']) && trim($payload['idempotency_key']) !== '') {
            return trim($payload['idempotency_key']);
        }

        if (isset($payload['call']['id'])) {
            return 'call:' . (string) $payload['call']['id'];
        }

        if (isset($payload['lead']['id']) && isset($payload['type'])) {
            return 'lead:' . (string) $payload['lead']['id'] . '|type:' . (string) $payload['type'];
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodePayload(string $payload): array
    {
        try {
            $decoded = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw WebhookValidationException::becauseInvalidPayload('Invalid JSON.');
        }

        if (!is_array($decoded)) {
            throw WebhookValidationException::becauseInvalidPayload('Decoded JSON must be an object.');
        }

        return $decoded;
    }
}
