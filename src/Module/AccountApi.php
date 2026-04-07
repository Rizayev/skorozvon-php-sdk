<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\Http\HttpTransport;

final readonly class AccountApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function balance(): ApiResponse
    {
        return $this->transport->request('GET', '/api/v2/account/balance', authMode: AuthMode::OAuth);
    }
}
