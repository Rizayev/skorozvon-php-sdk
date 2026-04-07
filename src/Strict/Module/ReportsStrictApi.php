<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\DTO\Request\CallsTotalReportRequest;
use Skorozvon\DTO\Request\ManagersEmploymentReportRequest;
use Skorozvon\DTO\Request\RecordsExportRequest;
use Skorozvon\Module\ReportsApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\Report\CallsTotalRecord;
use Skorozvon\Strict\Type\Report\CallsTotalReport;
use Skorozvon\Strict\Type\Report\ManagersEmploymentRecord;
use Skorozvon\Strict\Type\Report\ManagersEmploymentReport;
use Skorozvon\Strict\Type\Report\RecordsExportResult;

final readonly class ReportsStrictApi
{
    public function __construct(
        private ReportsApi $api,
    ) {}

    public function callsTotal(CallsTotalReportRequest $request, AuthMode $authMode = AuthMode::ApiKey): CallsTotalReport
    {
        $response = $this->api->callsTotal($request, $authMode);
        $records = array_map(static fn(array $row): CallsTotalRecord => CallsTotalRecord::fromArray($row), BodyExtractor::dataList($response));

        return new CallsTotalReport($records, $response->pagination, BodyExtractor::bodyArray($response));
    }

    public function managersEmployment(ManagersEmploymentReportRequest $request, AuthMode $authMode = AuthMode::ApiKey): ManagersEmploymentReport
    {
        $response = $this->api->managersEmployment($request, $authMode);
        $records = array_map(static fn(array $row): ManagersEmploymentRecord => ManagersEmploymentRecord::fromArray($row), BodyExtractor::dataList($response));

        return new ManagersEmploymentReport($records, $response->pagination, BodyExtractor::bodyArray($response));
    }

    public function exportRecords(string $reportName, RecordsExportRequest $request, AuthMode $authMode = AuthMode::ApiKey): RecordsExportResult
    {
        $data = BodyExtractor::dataObject($this->api->exportRecords($reportName, $request, $authMode));

        $urls = [];
        if (isset($data['urls']) && is_array($data['urls'])) {
            foreach ($data['urls'] as $url) {
                if (is_string($url)) {
                    $urls[] = $url;
                }
            }
        }

        return new RecordsExportResult($urls);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function run(string $reportName, array $payload, AuthMode $authMode = AuthMode::ApiKey): array
    {
        return BodyExtractor::bodyArray($this->api->run($reportName, $payload, $authMode));
    }
}
