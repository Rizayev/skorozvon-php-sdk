<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Query\LeadsListQuery;
use Skorozvon\DTO\Request\BulkDeleteRequest;
use Skorozvon\DTO\Request\LeadCreateRequest;
use Skorozvon\DTO\Request\LeadsImportRequest;
use Skorozvon\DTO\Request\LeadUpdateRequest;
use Skorozvon\Http\HttpTransport;

final readonly class LeadsApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function list(?LeadsListQuery $query = null): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/leads',
            query: $query?->toArray() ?? [],
            authMode: AuthMode::OAuth,
        );
    }

    public function get(int $leadId, bool $withAmocrm = false): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/leads/' . $leadId,
            query: $withAmocrm ? ['with_amocrm' => true] : [],
            authMode: AuthMode::OAuth,
        );
    }

    public function create(LeadCreateRequest $request): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/v2/leads',
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function update(int $leadId, LeadUpdateRequest $request): ApiResponse
    {
        return $this->transport->request(
            'PUT',
            '/api/v2/leads/' . $leadId,
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function delete(int $leadId): ApiResponse
    {
        return $this->transport->request(
            'DELETE',
            '/api/v2/leads/' . $leadId,
            authMode: AuthMode::OAuth,
        );
    }

    public function bulkDelete(BulkDeleteRequest $request): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/v2/leads/bulk_deletes',
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function getBulkDeleteStatus(int $bulkDeleteId): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/bulk_deletes/' . $bulkDeleteId,
            authMode: AuthMode::OAuth,
        );
    }

    public function import(LeadsImportRequest $request): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/v2/leads/import',
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function getImportStatus(int $importId): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/leads/import/' . $importId,
            authMode: AuthMode::OAuth,
        );
    }

    public function listByStoredFileId(int $storedFileId, ?LeadsListQuery $query = null): ApiResponse
    {
        $params = $query?->toArray() ?? [];
        $params['stored_file_id'] = $storedFileId;

        return $this->transport->request(
            'GET',
            '/api/v2/leads',
            query: $params,
            authMode: AuthMode::OAuth,
        );
    }
}
