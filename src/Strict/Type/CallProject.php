<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class CallProject
{
    public function __construct(
        public int $id,
        public ?string $title,
        public ?string $state,
        public ?int $substate,
        public ?string $type,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'call_project'),
            title: Decoder::optionalString($data, 'title'),
            state: Decoder::optionalString($data, 'state'),
            substate: Decoder::optionalInt($data, 'substate'),
            type: Decoder::optionalString($data, 'type'),
        );
    }
}
