<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class Scenario
{
    public function __construct(
        public int $id,
        public string $name,
        public ?bool $system,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'scenario'),
            name: Decoder::optionalString($data, 'name') ?? '',
            system: Decoder::optionalBool($data, 'system'),
        );
    }
}
