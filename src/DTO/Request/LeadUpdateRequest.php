<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use InvalidArgumentException;

final readonly class LeadUpdateRequest
{
    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        private array $payload,
    ) {
        if ($payload === []) {
            throw new InvalidArgumentException('Lead update payload must not be empty.');
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self($payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->payload;
    }
}
