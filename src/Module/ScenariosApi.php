<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Request\ScenarioRequest;
use Skorozvon\Http\HttpTransport;

final readonly class ScenariosApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function list(): ApiResponse
    {
        return $this->transport->request('GET', '/api/v2/scenarios', authMode: AuthMode::OAuth);
    }

    public function create(ScenarioRequest $request): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/v2/scenarios',
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function get(int $scenarioId): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/scenarios/' . $scenarioId,
            authMode: AuthMode::OAuth,
        );
    }

    public function update(int $scenarioId, ScenarioRequest $request): ApiResponse
    {
        return $this->transport->request(
            'PUT',
            '/api/v2/scenarios/' . $scenarioId,
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function delete(int $scenarioId): ApiResponse
    {
        return $this->transport->request(
            'DELETE',
            '/api/v2/scenarios/' . $scenarioId,
            authMode: AuthMode::OAuth,
        );
    }
}
