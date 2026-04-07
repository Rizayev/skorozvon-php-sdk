<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Query;

use Skorozvon\Support\ArrayCleaner;

final readonly class CallsListQuery
{
    public function __construct(
        public ?int $startTime = null,
        public ?int $endTime = null,
        public ?int $organizationId = null,
        public ?bool $sortByStart = null,
        public ?string $sortDirection = null,
        public ?int $page = null,
        public ?int $length = null,
    ) {}

    /**
     * @return array<string, scalar>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'organization_id' => $this->organizationId,
            'sort_by_start' => $this->sortByStart,
            'sort_direction' => $this->sortDirection,
            'page' => $this->page,
            'length' => $this->length,
        ]);
    }
}
