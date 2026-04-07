<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type\Report;

use Skorozvon\Contract\Pagination;

final readonly class ManagersEmploymentReport
{
    /** @var list<ManagersEmploymentRecord> */
    public array $records;

    /**
     * @param list<ManagersEmploymentRecord> $records
     * @param array<string, mixed> $rawBody
     */
    public function __construct(
        array $records,
        public ?Pagination $pagination,
        public array $rawBody,
    ) {
        $this->records = $records;
    }
}
