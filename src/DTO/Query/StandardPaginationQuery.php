<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Query;

use Skorozvon\Support\ArrayCleaner;

final readonly class StandardPaginationQuery
{
    public function __construct(
        public int $page = 1,
        public int $length = 10,
        public ?bool $withDeleted = null,
        public ?int $startTime = null,
        public ?int $endTime = null,
    ) {}

    /**
     * @return array<string, scalar>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'page' => $this->page,
            'length' => $this->length,
            'with_deleted' => $this->withDeleted,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
        ]);
    }
}
