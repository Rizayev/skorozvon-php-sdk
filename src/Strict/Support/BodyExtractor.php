<?php

declare(strict_types=1);

namespace Skorozvon\Strict\Support;

use Skorozvon\Contract\ApiResponse;

final class BodyExtractor
{
    /**
     * @return array<string, mixed>
     */
    public static function bodyArray(ApiResponse $response): array
    {
        if (!is_array($response->body)) {
            throw StrictDecodingException::invalidType('body', 'array', $response->body);
        }

        return $response->body;
    }

    /**
     * @return array<string, mixed>
     */
    public static function dataObject(ApiResponse $response): array
    {
        $body = self::bodyArray($response);

        if (array_key_exists('data', $body)) {
            $data = $body['data'];
            if (!is_array($data)) {
                throw StrictDecodingException::invalidType('body.data', 'array', $data);
            }

            return $data;
        }

        return $body;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function dataList(ApiResponse $response): array
    {
        $body = self::bodyArray($response);
        $source = $body['data'] ?? $body;

        if (!is_array($source)) {
            throw StrictDecodingException::invalidType('body.data', 'array', $source);
        }

        $items = [];
        foreach ($source as $item) {
            if (is_array($item)) {
                $items[] = $item;
            }
        }

        return $items;
    }
}
