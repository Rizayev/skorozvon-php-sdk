<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Query;

use Skorozvon\Support\ArrayCleaner;

final readonly class LeadsListQuery
{
    public function __construct(
        public int $page = 1,
        public int $length = 10,
        public ?int $callProjectId = null,
        public ?string $caseState = null,
        public ?bool $withAmocrm = null,
        public ?string $filterPhones = null,
        public ?OrderBy $order = null,
        public ?bool $withDeleted = null,
        public ?int $startTime = null,
        public ?int $endTime = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'page' => $this->page,
            'length' => $this->length,
            'call_project_id' => $this->callProjectId,
            'case_state' => $this->caseState,
            'with_amocrm' => $this->withAmocrm,
            'filter_phones' => $this->filterPhones,
            'order' => $this->order?->toArray(),
            'with_deleted' => $this->withDeleted,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
        ]);
    }
}
