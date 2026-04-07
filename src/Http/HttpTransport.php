<?php

declare(strict_types=1);

namespace Skorozvon\Http;

use Skorozvon\Auth\AuthMode;
use Skorozvon\Auth\AuthProviderInterface;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\Contract\Pagination;
use Skorozvon\Exception\ForbiddenException;
use Skorozvon\Exception\HttpException;
use Skorozvon\Exception\InvalidResponseException;
use Skorozvon\Exception\RateLimitException;
use Skorozvon\Exception\UnauthorizedException;
use Skorozvon\Exception\ValidationException;
use Skorozvon\Config\ClientConfig;

final class HttpTransport
{
    public function __construct(
        private readonly ClientConfig $config,
        private readonly HttpClientInterface $httpClient,
        private readonly AuthProviderInterface $oauthAuthProvider,
        private readonly AuthProviderInterface $apiKeyAuthProvider,
        private readonly AuthProviderInterface $noAuthProvider,
    ) {}

    /**
     * @param array<string, scalar|array<array-key, scalar>|null> $query
     * @param array<string, mixed>|null $body
     */
    public function request(
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
        AuthMode $authMode = AuthMode::OAuth,
    ): ApiResponse {
        $provider = $this->providerByMode($authMode);

        for ($attempt = 0; ; $attempt++) {
            $request = new HttpRequest(
                method: strtoupper($method),
                url: $this->buildUrl($path, $query),
                headers: $this->buildHeaders($provider, $body),
                body: $body === null ? null : json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            );

            $response = $this->httpClient->send($request);
            $decodedBody = $this->decodeResponseBody($response);

            if ($response->status === 401 && $authMode === AuthMode::OAuth && $attempt === 0) {
                $provider->handleUnauthorized();
                continue;
            }

            if ($this->isRetryableStatus($response->status) && $attempt < $this->config->maxRetries) {
                $this->sleepForRetry($attempt);
                continue;
            }

            if ($response->status >= 200 && $response->status < 300) {
                return new ApiResponse(
                    status: $response->status,
                    body: $decodedBody,
                    pagination: is_array($decodedBody) ? Pagination::fromBody($decodedBody) : null,
                    headers: $response->headers,
                );
            }

            $this->throwForErrorStatus($response->status, $decodedBody, $response->headers);
        }
    }

    private function providerByMode(AuthMode $authMode): AuthProviderInterface
    {
        return match ($authMode) {
            AuthMode::OAuth => $this->oauthAuthProvider,
            AuthMode::ApiKey => $this->apiKeyAuthProvider,
            AuthMode::None => $this->noAuthProvider,
        };
    }

    /**
     * @param array<string, string|array<string>> $headers
     */
    private function throwForErrorStatus(int $status, mixed $body, array $headers): void
    {
        if ($status === 401) {
            throw UnauthorizedException::fromBody($body);
        }

        if ($status === 403) {
            throw ForbiddenException::fromBody($body);
        }

        if ($status === 422) {
            $errors = is_array($body) ? ($body['errors'] ?? $body) : $body;
            throw new ValidationException(errors: $errors);
        }

        if ($status === 429) {
            $retryAfterRaw = $headers['retry-after'] ?? null;
            $retryAfter = is_string($retryAfterRaw) ? (int) $retryAfterRaw : null;
            throw new RateLimitException(responseBody: $body, retryAfterSeconds: $retryAfter);
        }

        throw HttpException::fromStatus($status, $body);
    }

    private function isRetryableStatus(int $status): bool
    {
        return $status === 429 || ($status >= 500 && $status <= 599);
    }

    private function sleepForRetry(int $attempt): void
    {
        if ($this->config->retryBaseDelayMs <= 0) {
            return;
        }

        $delayMs = $this->config->retryBaseDelayMs * (2 ** $attempt);
        usleep($delayMs * 1000);
    }

    /**
     * @param array<string, scalar|array<array-key, scalar>|null> $query
     */
    private function buildUrl(string $path, array $query): string
    {
        $normalizedPath = str_starts_with($path, '/') ? $path : '/' . $path;
        $url = $this->config->baseUrl . $normalizedPath;

        $filteredQuery = array_filter($query, static fn($value): bool => $value !== null);
        if ($filteredQuery === []) {
            return $url;
        }

        return $url . '?' . http_build_query($filteredQuery);
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, string>
     */
    private function buildHeaders(AuthProviderInterface $provider, ?array $body): array
    {
        $headers = [
            'Accept' => 'application/json',
        ];

        if ($body !== null) {
            $headers['Content-Type'] = 'application/json';
        }

        $authorization = $provider->getAuthorizationHeader();
        if ($authorization !== null && $authorization !== '') {
            $headers['Authorization'] = $authorization;
        }

        return $headers;
    }

    private function decodeResponseBody(HttpResponse $response): mixed
    {
        $trimmedBody = trim($response->body);
        if ($trimmedBody === '') {
            return null;
        }

        $contentType = strtolower((string) ($response->headers['content-type'] ?? ''));
        $shouldDecode = str_contains($contentType, 'application/json') || $this->looksLikeJson($trimmedBody);
        if (!$shouldDecode) {
            return $response->body;
        }

        try {
            return json_decode($trimmedBody, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw InvalidResponseException::becauseJsonDecodingFailed($response->body);
        }
    }

    private function looksLikeJson(string $payload): bool
    {
        return str_starts_with($payload, '{') || str_starts_with($payload, '[');
    }
}
