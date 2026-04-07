<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Request\ScenarioRequest;
use Skorozvon\Module\ScenariosApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\Scenario;

final readonly class ScenariosStrictApi
{
    public function __construct(
        private ScenariosApi $api,
    ) {}

    /** @return list<Scenario> */
    public function list(): array
    {
        return array_map(static fn(array $row): Scenario => Scenario::fromArray($row), BodyExtractor::dataList($this->api->list()));
    }

    public function create(ScenarioRequest $request): Scenario
    {
        return Scenario::fromArray(BodyExtractor::dataObject($this->api->create($request)));
    }

    public function get(int $scenarioId): Scenario
    {
        return Scenario::fromArray(BodyExtractor::dataObject($this->api->get($scenarioId)));
    }

    public function update(int $scenarioId, ScenarioRequest $request): Scenario
    {
        return Scenario::fromArray(BodyExtractor::dataObject($this->api->update($scenarioId, $request)));
    }

    public function delete(int $scenarioId): bool
    {
        $this->api->delete($scenarioId);

        return true;
    }
}
