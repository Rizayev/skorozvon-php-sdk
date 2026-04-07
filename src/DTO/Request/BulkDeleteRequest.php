<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use InvalidArgumentException;

final readonly class BulkDeleteRequest
{
    /** @var list<int> */
    public array $ids;

    /**
     * @param list<int> $ids
     */
    public function __construct(array $ids)
    {
        if ($ids === []) {
            throw new InvalidArgumentException('Bulk delete ids must not be empty.');
        }

        $this->ids = array_values($ids);
    }

    /**
     * @return array{ids:list<int>}
     */
    public function toArray(): array
    {
        return ['ids' => $this->ids];
    }
}
