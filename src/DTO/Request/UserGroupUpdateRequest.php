<?php

declare(strict_types=1);

namespace Skorozvon\DTO\Request;

final readonly class UserGroupUpdateRequest
{
    public function __construct(
        public string $title,
    ) {}

    /**
     * @return array{title:string}
     */
    public function toArray(): array
    {
        return ['title' => $this->title];
    }
}
