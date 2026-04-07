<?php

declare(strict_types=1);

namespace Skorozvon\Module;

use Skorozvon\Auth\AccessTokenProviderInterface;
use Skorozvon\Auth\AuthMode;
use Skorozvon\Config\ClientConfig;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\DTO\Query\CallsListQuery;
use Skorozvon\Exception\ConfigurationException;
use Skorozvon\Http\HttpTransport;

final readonly class CallsApi
{
    public function __construct(
        private HttpTransport $transport,
        private ClientConfig $config,
        private ?AccessTokenProviderInterface $accessTokenProvider,
    ) {}

    public function list(?CallsListQuery $query = null): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/calls',
            query: $query?->toArray() ?? [],
            authMode: AuthMode::OAuth,
        );
    }

    public function get(int $callId): ApiResponse
    {
        return $this->transport->request(
            'GET',
            '/api/v2/calls/' . $callId,
            authMode: AuthMode::OAuth,
        );
    }

    public function getRecordingUrl(int $callId): string
    {
        if ($this->accessTokenProvider === null) {
            throw ConfigurationException::becauseOAuthIsNotConfigured();
        }

        $token = urlencode($this->accessTokenProvider->getAccessToken());

        return $this->config->baseUrl . '/api/v2/calls/' . $callId . '.mp3?access_token=' . $token;
    }

    public function downloadRecording(int $callId): ApiResponse
    {
        if ($this->accessTokenProvider === null) {
            throw ConfigurationException::becauseOAuthIsNotConfigured();
        }

        return $this->transport->request(
            'GET',
            '/api/v2/calls/' . $callId . '.mp3',
            query: ['access_token' => $this->accessTokenProvider->getAccessToken()],
            authMode: AuthMode::None,
        );
    }
}
