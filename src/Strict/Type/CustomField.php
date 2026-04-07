<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class CustomField
{
    public function __construct(
        public int $id,
        public ?string $title,
        public ?string $fieldType,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'custom_field'),
            title: Decoder::optionalString($data, 'title'),
            fieldType: Decoder::optionalString($data, 'field_type') ?? Decoder::optionalString($data, 'type'),
        );
    }
}
