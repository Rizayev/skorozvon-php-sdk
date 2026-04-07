<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use InvalidArgumentException;
use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Query\CallProjectsListQuery;
use Skorozvon\Http\HttpTransport;

final readonly class CallProjectsApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function list(?CallProjectsListQuery $query = null): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/call_projects',
            query: $query?->toArray() ?? [],
            authMode: AuthMode::OAuth,
        );
    }

    public function start(int $projectId): ApiResponse
    {
        return $this->transport->request('POST', '/api/v2/call_projects/' . $projectId . '/start', authMode: AuthMode::OAuth);
    }

    public function stop(int $projectId): ApiResponse
    {
        return $this->transport->request('POST', '/api/v2/call_projects/' . $projectId . '/stop', authMode: AuthMode::OAuth);
    }

    public function complete(int $projectId): ApiResponse
    {
        return $this->transport->request('POST', '/api/v2/call_projects/' . $projectId . '/complete', authMode: AuthMode::OAuth);
    }

    /**
     * @param list<int> $leadIds
     */
    public function assignLeads(int $projectId, array $leadIds): ApiResponse
    {
        if ($leadIds === []) {
            throw new InvalidArgumentException('leadIds must not be empty.');
        }

        return $this->transport->request(
            'POST',
            '/api/v2/call_projects/' . $projectId . '/assign_leads',
            body: ['lead_ids' => array_values($leadIds)],
            authMode: AuthMode::OAuth,
        );
    }

    /**
     * @param array<int|string, string> $leadStates
     */
    public function updateLeads(int $projectId, array $leadStates): ApiResponse
    {
        if ($leadStates === []) {
            throw new InvalidArgumentException('leadStates must not be empty.');
        }

        return $this->transport->request(
            'POST',
            '/api/v2/call_projects/' . $projectId . '/update_leads',
            body: ['leads' => $leadStates],
            authMode: AuthMode::OAuth,
        );
    }

    public function statistic(int $projectId): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/call_projects/' . $projectId . '/statistic',
            authMode: AuthMode::OAuth,
        );
    }
}
