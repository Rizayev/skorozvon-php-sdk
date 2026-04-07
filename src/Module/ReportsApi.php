<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Request\CallsTotalReportRequest;
use Skorozvon\DTO\Request\ManagersEmploymentReportRequest;
use Skorozvon\DTO\Request\RecordsExportRequest;
use Skorozvon\Http\HttpTransport;

final readonly class ReportsApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function callsTotal(CallsTotalReportRequest $request, AuthMode $authMode = AuthMode::ApiKey): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/reports/calls_total.json',
            body: $request->toArray(),
            authMode: $authMode,
        );
    }

    public function managersEmployment(ManagersEmploymentReportRequest $request, AuthMode $authMode = AuthMode::ApiKey): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/reports/managers_employment.json',
            body: $request->toArray(),
            authMode: $authMode,
        );
    }

    public function exportRecords(string $reportName, RecordsExportRequest $request, AuthMode $authMode = AuthMode::ApiKey): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/reports/' . trim($reportName, '/') . '/records',
            body: $request->toArray(),
            authMode: $authMode,
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function run(string $reportName, array $payload, AuthMode $authMode = AuthMode::ApiKey): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/reports/' . trim($reportName, '/') . '.json',
            body: $payload,
            authMode: $authMode,
        );
    }
}
