<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use Skorozvon\Support\ArrayCleaner;

final readonly class ManagersEmploymentReportRequest
{
    public function __construct(
        public int $page = 1,
        public int $limit = 10,
        public ?ManagersEmploymentReportFilter $filter = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'page' => $this->page,
            'limit' => $this->limit,
            'filter' => $this->filter?->toArray(),
        ]);
    }
}
