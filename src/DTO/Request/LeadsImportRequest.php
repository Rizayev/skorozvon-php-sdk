<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

use InvalidArgumentException;
use Skorozvon\Support\ArrayCleaner;

final readonly class LeadsImportRequest
{
    /** @var list<array<string, mixed>> */
    public array $data;

    /** @var list<int>|null */
    public ?array $targets;

    /** @var list<string>|null */
    public ?array $tags;

    /**
     * @param list<array<string, mixed>> $data
     * @param list<int>|null $targets
     * @param list<string>|null $tags
     */
    public function __construct(
        public int $callProjectId,
        array $data,
        ?array $targets = null,
        ?array $tags = null,
        public ?string $duplicates = null,
    ) {
        if ($data === []) {
            throw new InvalidArgumentException('Import data must not be empty.');
        }

        $this->data = array_values($data);
        $this->targets = $targets !== null ? array_values($targets) : null;
        $this->tags = $tags !== null ? array_values($tags) : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ArrayCleaner::withoutNulls([
            'call_project_id' => $this->callProjectId,
            'data' => $this->data,
            'targets' => $this->targets,
            'tags' => $this->tags,
            'duplicates' => $this->duplicates,
        ]);
    }
}
