<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Module;

use Skorozvon\Module\AccountApi;
use Skorozvon\Strict\Support\BodyExtractor;
use Skorozvon\Strict\Support\Decoder;

final readonly class AccountStrictApi
{
    public function __construct(
        private AccountApi $api,
    ) {}

    public function balance(): float
    {
        $response = $this->api->balance();
        $body = BodyExtractor::bodyArray($response);

        if (array_key_exists('data', $body) && !is_array($body['data'])) {
            return (float) (is_numeric($body['data']) ? $body['data'] : 0);
        }

        $data = BodyExtractor::dataObject($response);

        return (float) (Decoder::optionalFloat($data, 'balance') ?? Decoder::optionalFloat($data, 'data') ?? 0);
    }
}
