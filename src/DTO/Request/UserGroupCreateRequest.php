<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use Skorozvon\Support\ArrayCleaner;

final readonly class UserGroupCreateRequest
{
    /** @var list<int>|null */
    public ?array $userIds;

    /**
     * @param list<int>|null $userIds
     */
    public function __construct(
        public string $title,
        ?array $userIds = null,
    ) {
        $this->userIds = $userIds !== null ? array_values($userIds) : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'title' => $this->title,
            'user_ids' => $this->userIds,
        ]);
    }
}
