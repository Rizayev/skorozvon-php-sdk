<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Support;

use RuntimeException;
use Skorozvon\Http\HttpClientInterface;
use Skorozvon\Http\HttpRequest;
use Skorozvon\Http\HttpResponse;

final class FakeHttpClient implements HttpClientInterface
{
    /** @var list<HttpResponse> */
    private array $queuedResponses = [];

    /** @var list<HttpRequest> */
    private array $requests = [];

    /**
     * @param list<HttpResponse> $responses
     */
    public function queueResponses(array $responses): void
    {
        foreach ($responses as $response) {
            $this->queuedResponses[] = $response;
        }
    }

    public function send(HttpRequest $request): HttpResponse
    {
        $this->requests[] = $request;

        if ($this->queuedResponses === []) {
            throw new RuntimeException('No queued fake response available.');
        }

        return array_shift($this->queuedResponses);
    }

    /**
     * @return list<HttpRequest>
     */
    public function requests(): array
    {
        return $this->requests;
    }
}
