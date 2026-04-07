<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Query\LeadsListQuery;
use Skorozvon\DTO\Request\BulkDeleteRequest;
use Skorozvon\DTO\Request\LeadCreateRequest;
use Skorozvon\DTO\Request\LeadsImportRequest;
use Skorozvon\DTO\Request\LeadUpdateRequest;
use Skorozvon\Module\LeadsApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\BulkDeleteJob;
use Skorozvon\Strict\Type\Lead;
use Skorozvon\Strict\Type\LeadImportJob;
use Skorozvon\Strict\Type\PaginatedResult;

final readonly class LeadsStrictApi
{
    public function __construct(
        private LeadsApi $api,
    ) {}

    public function list(?LeadsListQuery $query = null): PaginatedResult
    {
        $response = $this->api->list($query);
        $items = array_map(static fn(array $row): Lead => Lead::fromArray($row), BodyExtractor::dataList($response));

        return new PaginatedResult($items, $response->pagination, BodyExtractor::bodyArray($response));
    }

    public function get(int $leadId, bool $withAmocrm = false): Lead
    {
        return Lead::fromArray(BodyExtractor::dataObject($this->api->get($leadId, $withAmocrm)));
    }

    public function create(LeadCreateRequest $request): Lead
    {
        return Lead::fromArray(BodyExtractor::dataObject($this->api->create($request)));
    }

    public function update(int $leadId, LeadUpdateRequest $request): Lead
    {
        return Lead::fromArray(BodyExtractor::dataObject($this->api->update($leadId, $request)));
    }

    public function delete(int $leadId): bool
    {
        $this->api->delete($leadId);

        return true;
    }

    public function bulkDelete(BulkDeleteRequest $request): BulkDeleteJob
    {
        return BulkDeleteJob::fromArray(BodyExtractor::dataObject($this->api->bulkDelete($request)));
    }

    public function getBulkDeleteStatus(int $bulkDeleteId): BulkDeleteJob
    {
        return BulkDeleteJob::fromArray(BodyExtractor::dataObject($this->api->getBulkDeleteStatus($bulkDeleteId)));
    }

    public function import(LeadsImportRequest $request): LeadImportJob
    {
        return LeadImportJob::fromArray(BodyExtractor::dataObject($this->api->import($request)));
    }

    public function getImportStatus(int $importId): LeadImportJob
    {
        return LeadImportJob::fromArray(BodyExtractor::dataObject($this->api->getImportStatus($importId)));
    }

    public function listByStoredFileId(int $storedFileId, ?LeadsListQuery $query = null): PaginatedResult
    {
        $response = $this->api->listByStoredFileId($storedFileId, $query);
        $items = array_map(static fn(array $row): Lead => Lead::fromArray($row), BodyExtractor::dataList($response));

        return new PaginatedResult($items, $response->pagination, BodyExtractor::bodyArray($response));
    }
}
