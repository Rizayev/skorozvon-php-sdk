<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Query;

use InvalidArgumentException;

final readonly class OrderBy
{
    public function __construct(
        public string $column,
        public string $direction = 'asc',
    ) {
        $normalized = strtolower($this->direction);
        if ($normalized !== 'asc' && $normalized !== 'desc') {
            throw new InvalidArgumentException('Order direction must be asc or desc.');
        }
    }

    /**
     * @return array{column:string,direction:string}
     */
    public function toArray(): array
    {
        return [
            'column' => $this->column,
            'direction' => strtolower($this->direction),
        ];
    }
}
