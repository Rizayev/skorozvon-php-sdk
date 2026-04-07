<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use InvalidArgumentException;
use Skorozvon\Support\ArrayCleaner;

final readonly class CallsTotalReportRequest
{
    /** @var list<string>|string|null */
    public string|array|null $selectedFields;

    /**
     * @param list<string>|string|null $selectedFields
     */
    public function __construct(
        public int $startTime,
        public int $endTime,
        public int $page = 1,
        public int $length = 10,
        ?CallsTotalReportFilter $filter = null,
        string|array|null $selectedFields = null,
    ) {
        if ($this->endTime < $this->startTime) {
            throw new InvalidArgumentException('endTime must be greater than or equal to startTime.');
        }

        $this->selectedFields = $selectedFields;
        $this->filter = $filter;
    }

    public readonly ?CallsTotalReportFilter $filter;

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'page' => $this->page,
            'length' => $this->length,
            'filter' => $this->filter?->toArray(),
            'selected_fields' => $this->selectedFields,
        ]);
    }
}
