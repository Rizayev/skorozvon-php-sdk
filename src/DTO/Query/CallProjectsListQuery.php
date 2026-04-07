<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Query;

use Skorozvon\Support\ArrayCleaner;

final readonly class CallProjectsListQuery
{
    public function __construct(
        public ?string $type = null,
    ) {}

    /**
     * @return array<string, scalar>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'type' => $this->type,
        ]);
    }
}
