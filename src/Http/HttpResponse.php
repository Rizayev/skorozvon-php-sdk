<?php

declare(strict_types=1);

namespace Skorozvon\Http;

final readonly class HttpResponse
{
    /**
     * @param array<string, string|array<string>> $headers
     */
    public function __construct(
        public int $status,
        public string $body,
        public array $headers = [],
    ) {}
}
