<?php

declare(strict_types=1);

namespace Skorozvon\Contract;

final readonly class ApiResponse
{
    /**
     * @param array<string, string|array<string>> $headers
     */
    public function __construct(
        public int $status,
        public mixed $body,
        public ?Pagination $pagination = null,
        public array $headers = [],
    ) {}

    public function isSuccess(): bool
    {
        return $this->status >= 200 && $this->status < 300;
    }

    /**
     * @return array<int, mixed>
     */
    public function items(): array
    {
        if (!is_array($this->body) || !isset($this->body['data']) || !is_array($this->body['data'])) {
            return [];
        }

        return array_values($this->body['data']);
    }
}
