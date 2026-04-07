<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Request\CustomFieldRequest;
use Skorozvon\Http\HttpTransport;

final readonly class CustomFieldsApi
{
    public function __construct(
        private HttpTransport $transport,
    ) {}

    public function list(): ApiResponse
    {
        return $this->transport->request('GET', '/api/v2/custom_fields', authMode: AuthMode::OAuth);
    }

    public function create(CustomFieldRequest $request): ApiResponse
    {
        return $this->transport->request(
            'POST',
            '/api/v2/custom_fields',
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function update(int $customFieldId, CustomFieldRequest $request): ApiResponse
    {
        return $this->transport->request(
            'PUT',
            '/api/v2/custom_fields/' . $customFieldId,
            body: $request->toArray(),
            authMode: AuthMode::OAuth,
        );
    }

    public function delete(int $customFieldId): ApiResponse
    {
        return $this->transport->request(
            'DELETE',
            '/api/v2/custom_fields/' . $customFieldId,
            authMode: AuthMode::OAuth,
        );
    }
}
