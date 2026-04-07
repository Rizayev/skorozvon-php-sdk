<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use Skorozvon\Support\ArrayCleaner;

final readonly class CallsTotalReportFilter
{
    /** @var list<int>|string|null */
    public string|array|null $resultsIds;

    /** @var list<int>|string|null */
    public string|array|null $scenariosIds;

    /** @var list<string>|string|null */
    public string|array|null $types;

    /** @var list<int>|string|null */
    public string|array|null $usersIds;

    /** @var list<string>|string|null */
    public string|array|null $usersEmails;

    /** @var list<string>|string|null */
    public string|array|null $tags;

    /**
     * @param list<int>|string|null $resultsIds
     * @param list<int>|string|null $scenariosIds
     * @param list<string>|string|null $types
     * @param list<int>|string|null $usersIds
     * @param list<string>|string|null $usersEmails
     * @param list<string>|string|null $tags
     */
    public function __construct(
        string|array|null $resultsIds = null,
        string|array|null $scenariosIds = null,
        string|array|null $types = null,
        string|array|null $usersIds = null,
        string|array|null $usersEmails = null,
        string|array|null $tags = null,
    ) {
        $this->resultsIds = $resultsIds;
        $this->scenariosIds = $scenariosIds;
        $this->types = $types;
        $this->usersIds = $usersIds;
        $this->usersEmails = $usersEmails;
        $this->tags = $tags;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'results_ids' => $this->resultsIds,
            'scenarios_ids' => $this->scenariosIds,
            'types' => $this->types,
            'users_ids' => $this->usersIds,
            'users_emails' => $this->usersEmails,
            'tags' => $this->tags,
        ]);
    }
}
