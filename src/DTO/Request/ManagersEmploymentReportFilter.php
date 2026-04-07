<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use Skorozvon\Support\ArrayCleaner;

final readonly class ManagersEmploymentReportFilter
{
    /** @var string|list<string>|null */
    public string|array|null $range;

    /** @var string|list<string>|null */
    public string|array|null $types;

    /** @var string|list<int>|null */
    public string|array|null $usersIds;

    /**
     * @param string|list<string>|null $range
     * @param string|list<string>|null $types
     * @param string|list<int>|null $usersIds
     */
    public function __construct(
        string|array|null $range = null,
        string|array|null $types = null,
        string|array|null $usersIds = null,
    ) {
        $this->range = $range;
        $this->types = $types;
        $this->usersIds = $usersIds;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'range' => $this->range,
            'types' => $this->types,
            'users_ids' => $this->usersIds,
        ]);
    }
}
