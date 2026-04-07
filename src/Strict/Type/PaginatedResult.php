<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Contract\Pagination;

final readonly class PaginatedResult
{
    /**
     * @param list<object> $items
     * @param array<string, mixed> $rawBody
     */
    public function __construct(
        public array $items,
        public ?Pagination $pagination,
        public array $rawBody,
    ) {}
}
