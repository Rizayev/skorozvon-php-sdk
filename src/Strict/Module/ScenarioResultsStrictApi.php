<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Request\ScenarioResultRequest;
use Skorozvon\Module\ScenarioResultsApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\ScenarioResult;

final readonly class ScenarioResultsStrictApi
{
    public function __construct(
        private ScenarioResultsApi $api,
    ) {}

    /** @return list<ScenarioResult> */
    public function list(int $scenarioId): array
    {
        return array_map(static fn(array $row): ScenarioResult => ScenarioResult::fromArray($row), BodyExtractor::dataList($this->api->list($scenarioId)));
    }

    public function create(int $scenarioId, ScenarioResultRequest $request): ScenarioResult
    {
        return ScenarioResult::fromArray(BodyExtractor::dataObject($this->api->create($scenarioId, $request)));
    }

    public function get(int $scenarioId, int $resultId): ScenarioResult
    {
        return ScenarioResult::fromArray(BodyExtractor::dataObject($this->api->get($scenarioId, $resultId)));
    }

    public function update(int $scenarioId, int $resultId, ScenarioResultRequest $request): ScenarioResult
    {
        return ScenarioResult::fromArray(BodyExtractor::dataObject($this->api->update($scenarioId, $resultId, $request)));
    }

    public function delete(int $scenarioId, int $resultId): bool
    {
        $this->api->delete($scenarioId, $resultId);

        return true;
    }
}
