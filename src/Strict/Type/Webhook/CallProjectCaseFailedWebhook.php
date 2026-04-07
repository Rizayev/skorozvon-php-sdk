<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type\Webhook;

final readonly class CallProjectCaseFailedWebhook
{
    /** @param array<string, mixed> $payload */
    public function __construct(
        public ?string $idempotencyKey,
        public int $leadId,
        public ?int $callProjectId,
        public array $payload,
    ) {}
}
