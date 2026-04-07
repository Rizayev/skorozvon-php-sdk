<?php

declare(strict_types=1);

namespace Skorozvon\Http;

use Skorozvon\Exception\ConnectionException;

final class CurlHttpClient implements HttpClientInterface
{
    public function __construct(
        private readonly int $connectTimeoutSeconds = 10,
        private readonly int $timeoutSeconds = 30,
    ) {}

    public function send(HttpRequest $request): HttpResponse
    {
        $ch = curl_init($request->url);
        if ($ch === false) {
            throw ConnectionException::fromCurlError('Failed to initialize cURL.');
        }

        $headers = [];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => $this->connectTimeoutSeconds,
            CURLOPT_TIMEOUT        => $this->timeoutSeconds,
            CURLOPT_CUSTOMREQUEST  => strtoupper($request->method),
            CURLOPT_HTTPHEADER     => $this->formatHeaders($request->headers),
            CURLOPT_HEADERFUNCTION => static function ($curl, string $line) use (&$headers): int {
                $trimmed = trim($line);
                if ($trimmed === '' || !str_contains($line, ':')) {
                    return strlen($line);
                }

                [$key, $value] = explode(':', $line, 2);
                $normalizedKey = strtolower(trim($key));
                $normalizedVal = trim($value);

                if (!isset($headers[$normalizedKey])) {
                    $headers[$normalizedKey] = $normalizedVal;
                } elseif (is_array($headers[$normalizedKey])) {
                    $headers[$normalizedKey][] = $normalizedVal;
                } else {
                    $headers[$normalizedKey] = [$headers[$normalizedKey], $normalizedVal];
                }

                return strlen($line);
            },
        ]);

        if ($request->body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $request->body);
        }

        $rawBody = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($rawBody === false || $error !== '') {
            throw ConnectionException::fromCurlError($error !== '' ? $error : 'Unknown transport error.');
        }

        return new HttpResponse(
            status: $status,
            body: (string) $rawBody,
            headers: $headers,
        );
    }

    /**
     * @param array<string, string> $headers
     * @return list<string>
     */
    private function formatHeaders(array $headers): array
    {
        $formatted = [];
        foreach ($headers as $key => $value) {
            $formatted[] = $key . ': ' . $value;
        }

        return $formatted;
    }
}
