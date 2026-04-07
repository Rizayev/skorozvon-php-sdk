<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\DTO\Query\CallsListQuery;
use Skorozvon\Module\CallsApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Type\CallRecord;
use Skorozvon\Strict\Type\PaginatedResult;

final readonly class CallsStrictApi
{
    public function __construct(
        private CallsApi $api,
    ) {}

    public function list(?CallsListQuery $query = null): PaginatedResult
    {
        $response = $this->api->list($query);
        $items = array_map(static fn(array $row): CallRecord => CallRecord::fromArray($row), BodyExtractor::dataList($response));

        return new PaginatedResult($items, $response->pagination, BodyExtractor::bodyArray($response));
    }

    public function get(int $callId): CallRecord
    {
        return CallRecord::fromArray(BodyExtractor::dataObject($this->api->get($callId)));
    }

    public function getRecordingUrl(int $callId): string
    {
        return $this->api->getRecordingUrl($callId);
    }

    public function downloadRecording(int $callId): string
    {
        $response = $this->api->downloadRecording($callId);

        return is_string($response->body) ? $response->body : '';
    }
}
