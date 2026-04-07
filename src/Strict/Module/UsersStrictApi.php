<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Query\StandardPaginationQuery;
use Skorozvon\Module\UsersApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\PaginatedResult;
use Skorozvon\Strict\Type\User;

final readonly class UsersStrictApi
{
    public function __construct(
        private UsersApi $api,
    ) {}

    public function list(?StandardPaginationQuery $query = null): PaginatedResult
    {
        $response = $this->api->list($query);
        $items = array_map(static fn(array $row): User => User::fromArray($row), BodyExtractor::dataList($response));

        return new PaginatedResult($items, $response->pagination, BodyExtractor::bodyArray($response));
    }
}
