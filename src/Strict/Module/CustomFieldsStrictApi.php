<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Request\CustomFieldRequest;
use Skorozvon\Module\CustomFieldsApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\CustomField;

final readonly class CustomFieldsStrictApi
{
    public function __construct(
        private CustomFieldsApi $api,
    ) {}

    /** @return list<CustomField> */
    public function list(): array
    {
        $response = $this->api->list();

        return array_map(static fn(array $row): CustomField => CustomField::fromArray($row), BodyExtractor::dataList($response));
    }

    public function create(CustomFieldRequest $request): CustomField
    {
        return CustomField::fromArray(BodyExtractor::dataObject($this->api->create($request)));
    }

    public function update(int $customFieldId, CustomFieldRequest $request): CustomField
    {
        return CustomField::fromArray(BodyExtractor::dataObject($this->api->update($customFieldId, $request)));
    }

    public function delete(int $customFieldId): bool
    {
        $this->api->delete($customFieldId);

        return true;
    }
}
