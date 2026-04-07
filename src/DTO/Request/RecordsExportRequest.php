<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use InvalidArgumentException;
use Skorozvon\Support\ArrayCleaner;

final readonly class RecordsExportRequest
{
    public function __construct(
        public int $startTime,
        public int $endTime,
        public ?CallsTotalReportFilter $filter = null,
    ) {
        if ($this->endTime < $this->startTime) {
            throw new InvalidArgumentException('endTime must be greater than or equal to startTime.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'filter' => $this->filter?->toArray(),
        ]);
    }
}
