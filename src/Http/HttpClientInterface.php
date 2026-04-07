<?php

declare(strict_types=1);

namespace Skorozvon\Http;

interface HttpClientInterface
{
    public function send(HttpRequest $request): HttpResponse;
}
