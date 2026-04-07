<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Request\ScenarioResultRequest;
use Skorozvon\Http\HttpTransport;

final readonly class ScenarioResultsApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function list(int $scenarioId): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/scenarios/' . $scenarioId . '/results',
            authMode: AuthMode::OAuth,
        );
    }

    public function create(int $scenarioId, ScenarioResultRequest $request): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/v2/scenarios/' . $scenarioId . '/results',
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function get(int $scenarioId, int $resultId): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/scenarios/' . $scenarioId . '/results/' . $resultId,
            authMode: AuthMode::OAuth,
        );
    }

    public function update(int $scenarioId, int $resultId, ScenarioResultRequest $request): ApiResponse
    {
        return $this->transport->request(
            'PUT',
            '/api/v2/scenarios/' . $scenarioId . '/results/' . $resultId,
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function delete(int $scenarioId, int $resultId): ApiResponse
    {
        return $this->transport->request(
            'DELETE',
            '/api/v2/scenarios/' . $scenarioId . '/results/' . $resultId,
            authMode: AuthMode::OAuth,
        );
    }
}
