<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Query\StandardPaginationQuery;
use Skorozvon\DTO\Request\UserGroupCreateRequest;
use Skorozvon\DTO\Request\UserGroupUpdateRequest;
use Skorozvon\Module\UserGroupsApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\PaginatedResult;
use Skorozvon\Strict\Type\UserGroup;

final readonly class UserGroupsStrictApi
{
    public function __construct(
        private UserGroupsApi $api,
    ) {}

    public function list(?StandardPaginationQuery $query = null): PaginatedResult
    {
        $response = $this->api->list($query);
        $items = array_map(static fn(array $row): UserGroup => UserGroup::fromArray($row), BodyExtractor::dataList($response));

        return new PaginatedResult($items, $response->pagination, BodyExtractor::bodyArray($response));
    }

    public function create(UserGroupCreateRequest $request): UserGroup
    {
        return UserGroup::fromArray(BodyExtractor::dataObject($this->api->create($request)));
    }

    public function update(int $groupId, UserGroupUpdateRequest $request): UserGroup
    {
        return UserGroup::fromArray(BodyExtractor::dataObject($this->api->update($groupId, $request)));
    }

    /** @param list<int> $userIds */
    public function addUsers(int $groupId, array $userIds): ?UserGroup
    {
        $response = $this->api->addUsers($groupId, $userIds);
        $body = BodyExtractor::bodyArray($response);

        if ($body === []) {
            return null;
        }

        return UserGroup::fromArray(BodyExtractor::dataObject($response));
    }

    /** @param list<int> $userIds */
    public function removeUsers(int $groupId, array $userIds): ?UserGroup
    {
        $response = $this->api->removeUsers($groupId, $userIds);
        $body = BodyExtractor::bodyArray($response);

        if ($body === []) {
            return null;
        }

        return UserGroup::fromArray(BodyExtractor::dataObject($response));
    }
}
