<?php

declare(strict_types=1);

namespace Skorozvon\Contract;

final readonly class Pagination
{
    public function __construct(
        public int $total,
        public int $length,
        public int $page,
        public int $totalPages,
    ) {}

    /**
     * @param array<string, mixed> $body
     */
    public static function fromBody(array $body): ?self
    {
        if (isset($body['pagination']) && is_array($body['pagination'])) {
            $body = $body['pagination'];
        }

        if (
            !isset($body['total']) ||
            !isset($body['length']) ||
            !isset($body['page']) ||
            !isset($body['total_pages'])
        ) {
            return null;
        }

        return new self(
            (int) $body['total'],
            (int) $body['length'],
            (int) $body['page'],
            (int) $body['total_pages'],
        );
    }

    /**
     * @return array{total:int,length:int,page:int,total_pages:int}
     */
    public function toArray(): array
    {
        return [
            'total'       => $this->total,
            'length'      => $this->length,
            'page'        => $this->page,
            'total_pages' => $this->totalPages,
        ];
    }
}
