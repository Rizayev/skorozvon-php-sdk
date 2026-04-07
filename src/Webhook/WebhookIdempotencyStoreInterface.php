<?php

declare(strict_types=1);

namespace Skorozvon\Webhook;

interface WebhookIdempotencyStoreInterface
{
    public function has(string $key): bool;

    public function put(string $key, int $ttlSeconds): void;

    public function prune(): void;
}
