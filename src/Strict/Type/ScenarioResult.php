<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Type;

use Skorozvon\Strict\Support\Decoder;

final readonly class ScenarioResult
{
    public function __construct(
        public int $id,
        public ?string $name,
        public ?string $comment,
        public ?string $groupTitle,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decoder::requireInt($data, 'id', 'scenario_result'),
            name: Decoder::optionalString($data, 'name'),
            comment: Decoder::optionalString($data, 'comment'),
            groupTitle: Decoder::optionalString($data, 'group_title'),
        );
    }
}
