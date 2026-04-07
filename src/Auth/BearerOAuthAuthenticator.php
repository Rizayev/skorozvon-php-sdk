<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

use Skorozvon\Config\ClientConfig;
use Skorozvon\Exception\InvalidResponseException;
use Skorozvon\Exception\UnauthorizedException;
use Skorozvon\Http\HttpClientInterface;
use Skorozvon\Http\HttpRequest;

final class BearerOAuthAuthenticator implements AuthProviderInterface, AccessTokenProviderInterface
{
    private ?OAuthToken $token = null;

    /** @var \Closure():int */
    private \Closure $clock;

    public function __construct(
        private readonly OAuthCredentials $credentials,
        private readonly HttpClientInterface $httpClient,
        private readonly ClientConfig $config,
        ?callable $clock = null,
    ) {
        $this->clock = $clock !== null ? $clock(...) : static fn(): int => time();
    }

    public function getAuthorizationHeader(): ?string
    {
        $now = ($this->clock)();

        if ($this->token === null) {
            $this->token = $this->requestPasswordToken();
        } elseif ($this->token->isExpiringSoon($now, $this->config->tokenRefreshLeewaySeconds)) {
            $this->token = $this->refreshTokenOrIssueNew();
        }

        return 'Bearer ' . $this->token->accessToken;
    }

    public function getAccessToken(): string
    {
        $this->getAuthorizationHeader();

        if ($this->token === null) {
            throw UnauthorizedException::fromBody();
        }

        return $this->token->accessToken;
    }

    public function handleUnauthorized(): void
    {
        $this->token = null;
    }

    private function refreshTokenOrIssueNew(): OAuthToken
    {
        if ($this->token?->refreshToken === null) {
            return $this->requestPasswordToken();
        }

        try {
            return $this->requestToken([
                'grant_type'    => 'refresh_token',
                'refresh_token' => $this->token->refreshToken,
                'client_id'     => $this->credentials->clientId,
                'client_secret' => $this->credentials->clientSecret,
            ], 'Bearer ' . $this->token->accessToken);
        } catch (UnauthorizedException) {
            return $this->requestPasswordToken();
        }
    }

    private function requestPasswordToken(): OAuthToken
    {
        return $this->requestToken([
            'grant_type'    => 'password',
            'username'      => $this->credentials->username,
            'api_key'       => $this->credentials->apiKey,
            'client_id'     => $this->credentials->clientId,
            'client_secret' => $this->credentials->clientSecret,
        ]);
    }

    /**
     * @param array<string, string> $payload
     */
    private function requestToken(array $payload, ?string $authorizationHeader = null): OAuthToken
    {
        $headers = [
            'Accept'       => 'application/json',
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];

        if ($authorizationHeader !== null) {
            $headers['Authorization'] = $authorizationHeader;
        }

        $response = $this->httpClient->send(new HttpRequest(
            method: 'POST',
            url: $this->config->baseUrl . '/oauth/token',
            headers: $headers,
            body: http_build_query($payload),
        ));

        $body = $this->decodeJson($response->body);
        if (!is_array($body)) {
            throw InvalidResponseException::becauseJsonDecodingFailed($response->body);
        }

        if ($response->status < 200 || $response->status >= 300) {
            throw UnauthorizedException::fromBody($body);
        }

        if (!isset($body['access_token']) || !is_string($body['access_token'])) {
            throw InvalidResponseException::becauseJsonDecodingFailed($response->body);
        }

        $expiresIn = isset($body['expires_in']) ? (int) $body['expires_in'] : 7200;
        $tokenType = isset($body['token_type']) && is_string($body['token_type']) ? $body['token_type'] : 'Bearer';
        $refreshToken = isset($body['refresh_token']) && is_string($body['refresh_token']) ? $body['refresh_token'] : null;

        return new OAuthToken(
            accessToken: $body['access_token'],
            refreshToken: $refreshToken,
            expiresAtUnix: ($this->clock)() + $expiresIn,
            tokenType: $tokenType,
        );
    }

    private function decodeJson(string $rawBody): mixed
    {
        $trimmed = trim($rawBody);
        if ($trimmed === '') {
            return null;
        }

        try {
            return json_decode($trimmed, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw InvalidResponseException::becauseJsonDecodingFailed($rawBody);
        }
    }
}
