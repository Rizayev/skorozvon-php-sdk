<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Query\CallProjectsListQuery;
use Skorozvon\Module\CallProjectsApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\CallProject;
use Skorozvon\Strict\Type\CallProjectStatistic;

final readonly class CallProjectsStrictApi
{
    public function __construct(
        private CallProjectsApi $api,
    ) {}

    /** @return list<CallProject> */
    public function list(?CallProjectsListQuery $query = null): array
    {
        return array_map(static fn(array $row): CallProject => CallProject::fromArray($row), BodyExtractor::dataList($this->api->list($query)));
    }

    public function start(int $projectId): bool
    {
        $this->api->start($projectId);

        return true;
    }

    public function stop(int $projectId): bool
    {
        $this->api->stop($projectId);

        return true;
    }

    public function complete(int $projectId): bool
    {
        $this->api->complete($projectId);

        return true;
    }

    /** @param list<int> $leadIds */
    public function assignLeads(int $projectId, array $leadIds): bool
    {
        $this->api->assignLeads($projectId, $leadIds);

        return true;
    }

    /** @param array<int|string, string> $leadStates */
    public function updateLeads(int $projectId, array $leadStates): bool
    {
        $this->api->updateLeads($projectId, $leadStates);

        return true;
    }

    public function statistic(int $projectId): CallProjectStatistic
    {
        return CallProjectStatistic::fromArray(BodyExtractor::dataObject($this->api->statistic($projectId)));
    }
}
