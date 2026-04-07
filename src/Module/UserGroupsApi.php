<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use InvalidArgumentException;
use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Query\StandardPaginationQuery;
use Skorozvon\DTO\Request\UserGroupCreateRequest;
use Skorozvon\DTO\Request\UserGroupUpdateRequest;
use Skorozvon\Http\HttpTransport;

final readonly class UserGroupsApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function list(?StandardPaginationQuery $query = null): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/user_groups',
            query: $query?->toArray() ?? [],
            authMode: AuthMode::OAuth,
        );
    }

    public function create(UserGroupCreateRequest $request): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/v2/user_groups/',
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function update(int $groupId, UserGroupUpdateRequest $request): ApiResponse
    {
        return $this->transport->request(
            'PUT',
            '/api/v2/user_groups/' . $groupId,
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    /**
     * @param list<int> $userIds
     */
    public function addUsers(int $groupId, array $userIds): ApiResponse
    {
        if ($userIds === []) {
            throw new InvalidArgumentException('User IDs must not be empty.');
        }

        return $this->transport->request(
            'PUT',
            '/api/v2/user_groups/' . $groupId . '/add_users',
            body: ['user_ids' => array_values($userIds)],
            authMode: AuthMode::OAuth,
        );
    }

    /**
     * @param list<int> $userIds
     */
    public function removeUsers(int $groupId, array $userIds): ApiResponse
    {
        if ($userIds === []) {
            throw new InvalidArgumentException('User IDs must not be empty.');
        }

        return $this->transport->request(
            'PUT',
            '/api/v2/user_groups/' . $groupId . '/remove_users',
            body: ['user_ids' => array_values($userIds)],
            authMode: AuthMode::OAuth,
        );
    }
}
