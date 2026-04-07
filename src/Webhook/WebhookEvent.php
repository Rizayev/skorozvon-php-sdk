<?php

declare(strict_types=1);

namespace Skorozvon\Webhook;

final readonly class WebhookEvent
{
    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        public WebhookType $type,
        public array $payload,
        public ?string $idempotencyKey = null,
    ) {}
}
