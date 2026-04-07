<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class LeadImportJob
{
    public function __construct(
        public int $id,
        public ?string $state,
        public ?int $totalCount,
        public ?int $insertedCount,
        public ?int $duplicatesCount,
        public ?int $invalidCount,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'lead_import'),
            state: Decoder::optionalString($data, 'state'),
            totalCount: Decoder::optionalInt($data, 'total_count'),
            insertedCount: Decoder::optionalInt($data, 'inserted_count'),
            duplicatesCount: Decoder::optionalInt($data, 'duplicates_count'),
            invalidCount: Decoder::optionalInt($data, 'invalid_count'),
        );
    }
}
