<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Query\StandardPaginationQuery;
use Skorozvon\Http\HttpTransport;

final readonly class UsersApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function list(?StandardPaginationQuery $query = null): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/users',
            query: $query?->toArray() ?? [],
            authMode: AuthMode::OAuth,
        );
    }
}
