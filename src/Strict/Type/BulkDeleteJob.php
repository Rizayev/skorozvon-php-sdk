<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class BulkDeleteJob
{
    public function __construct(
        public int $id,
        public ?string $state,
        public ?string $errors,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'bulk_delete'),
            state: Decoder::optionalString($data, 'state'),
            errors: Decoder::optionalString($data, 'errors'),
        );
    }
}
