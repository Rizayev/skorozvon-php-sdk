<?php

declare(strict_types=1);

namespace Skorozvon\Webhook;

final class InMemoryWebhookIdempotencyStore implements WebhookIdempotencyStoreInterface
{
    /** @var array<string, int> */
    private array $storage = [];

    public function has(string $key): bool
    {
        $this->prune();

        return isset($this->storage[$key]);
    }

    public function put(string $key, int $ttlSeconds): void
    {
        $this->storage[$key] = time() + max(1, $ttlSeconds);
    }

    public function prune(): void
    {
        $now = time();
        foreach ($this->storage as $key => $expiresAt) {
            if ($expiresAt <= $now) {
                unset($this->storage[$key]);
            }
        }
    }
}
