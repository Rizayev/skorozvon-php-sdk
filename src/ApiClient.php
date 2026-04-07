<?php

declare(strict_types=1);

namespace Skorozvon;

use Skorozvon\Auth\AccessTokenProviderInterface;
use Skorozvon\Auth\ApiKeyAuthenticator;
use Skorozvon\Auth\AuthMode;
use Skorozvon\Auth\BearerOAuthAuthenticator;
use Skorozvon\Auth\NoAuthProvider;
use Skorozvon\Auth\OAuthCredentials;
use Skorozvon\Config\ClientConfig;
use Skorozvon\Contract\ApiResponse;
use Skorozvon\Http\CurlHttpClient;
use Skorozvon\Http\HttpClientInterface;
use Skorozvon\Http\HttpTransport;
use Skorozvon\Module\AccountApi;
use Skorozvon\Module\AuthApi;
use Skorozvon\Module\CallProjectsApi;
use Skorozvon\Module\CallsApi;
use Skorozvon\Module\CustomFieldsApi;
use Skorozvon\Module\LeadsApi;
use Skorozvon\Module\ReportsApi;
use Skorozvon\Module\ScenarioResultsApi;
use Skorozvon\Module\ScenariosApi;
use Skorozvon\Module\UserGroupsApi;
use Skorozvon\Module\UsersApi;
use Skorozvon\Module\WebhooksApi;
use Skorozvon\Strict\Module\AccountStrictApi;
use Skorozvon\Strict\Module\CallProjectsStrictApi;
use Skorozvon\Strict\Module\CallsStrictApi;
use Skorozvon\Strict\Module\CustomFieldsStrictApi;
use Skorozvon\Strict\Module\LeadsStrictApi;
use Skorozvon\Strict\Module\ReportsStrictApi;
use Skorozvon\Strict\Module\ScenarioResultsStrictApi;
use Skorozvon\Strict\Module\ScenariosStrictApi;
use Skorozvon\Strict\Module\UserGroupsStrictApi;
use Skorozvon\Strict\Module\UsersStrictApi;
use Skorozvon\Strict\Module\WebhooksStrictApi;
use Skorozvon\Strict\StrictFacade;

final class ApiClient
{
    private readonly ClientConfig $config;
    private readonly HttpTransport $transport;
    private readonly ?AccessTokenProviderInterface $accessTokenProvider;

    private ?AuthApi $authApi = null;
    private ?AccountApi $accountApi = null;
    private ?UsersApi $usersApi = null;
    private ?UserGroupsApi $userGroupsApi = null;
    private ?LeadsApi $leadsApi = null;
    private ?CallsApi $callsApi = null;
    private ?CustomFieldsApi $customFieldsApi = null;
    private ?ScenariosApi $scenariosApi = null;
    private ?ScenarioResultsApi $scenarioResultsApi = null;
    private ?CallProjectsApi $callProjectsApi = null;
    private ?ReportsApi $reportsApi = null;
    private ?WebhooksApi $webhooksApi = null;
    private ?StrictFacade $strictFacade = null;

    public function __construct(
        ?OAuthCredentials $oauthCredentials = null,
        ?string $apiKey = null,
        ?ClientConfig $config = null,
        ?HttpClientInterface $httpClient = null,
    ) {
        $this->config = $config ?? new ClientConfig();
        $resolvedHttpClient = $httpClient ?? new CurlHttpClient(
            connectTimeoutSeconds: $this->config->connectTimeoutSeconds,
            timeoutSeconds: $this->config->timeoutSeconds,
        );

        $oauthProvider = $oauthCredentials !== null
            ? new BearerOAuthAuthenticator($oauthCredentials, $resolvedHttpClient, $this->config)
            : new NoAuthProvider();

        $apiKeyProvider = $apiKey !== null && $apiKey !== ''
            ? new ApiKeyAuthenticator($apiKey)
            : new NoAuthProvider();

        $this->accessTokenProvider = $oauthProvider instanceof AccessTokenProviderInterface
            ? $oauthProvider
            : null;

        $this->transport = new HttpTransport(
            config: $this->config,
            httpClient: $resolvedHttpClient,
            oauthAuthProvider: $oauthProvider,
            apiKeyAuthProvider: $apiKeyProvider,
            noAuthProvider: new NoAuthProvider(),
        );
    }

    public function auth(): AuthApi
    {
        if ($this->authApi === null) {
            $this->authApi = new AuthApi($this->accessTokenProvider);
        }

        return $this->authApi;
    }

    public function account(): AccountApi
    {
        if ($this->accountApi === null) {
            $this->accountApi = new AccountApi($this->transport);
        }

        return $this->accountApi;
    }

    public function users(): UsersApi
    {
        if ($this->usersApi === null) {
            $this->usersApi = new UsersApi($this->transport);
        }

        return $this->usersApi;
    }

    public function userGroups(): UserGroupsApi
    {
        if ($this->userGroupsApi === null) {
            $this->userGroupsApi = new UserGroupsApi($this->transport);
        }

        return $this->userGroupsApi;
    }

    public function leads(): LeadsApi
    {
        if ($this->leadsApi === null) {
            $this->leadsApi = new LeadsApi($this->transport);
        }

        return $this->leadsApi;
    }

    public function calls(): CallsApi
    {
        if ($this->callsApi === null) {
            $this->callsApi = new CallsApi($this->transport, $this->config, $this->accessTokenProvider);
        }

        return $this->callsApi;
    }

    public function customFields(): CustomFieldsApi
    {
        if ($this->customFieldsApi === null) {
            $this->customFieldsApi = new CustomFieldsApi($this->transport);
        }

        return $this->customFieldsApi;
    }

    public function scenarios(): ScenariosApi
    {
        if ($this->scenariosApi === null) {
            $this->scenariosApi = new ScenariosApi($this->transport);
        }

        return $this->scenariosApi;
    }

    public function scenarioResults(): ScenarioResultsApi
    {
        if ($this->scenarioResultsApi === null) {
            $this->scenarioResultsApi = new ScenarioResultsApi($this->transport);
        }

        return $this->scenarioResultsApi;
    }

    public function callProjects(): CallProjectsApi
    {
        if ($this->callProjectsApi === null) {
            $this->callProjectsApi = new CallProjectsApi($this->transport);
        }

        return $this->callProjectsApi;
    }

    public function reports(): ReportsApi
    {
        if ($this->reportsApi === null) {
            $this->reportsApi = new ReportsApi($this->transport);
        }

        return $this->reportsApi;
    }

    public function webhooks(): WebhooksApi
    {
        if ($this->webhooksApi === null) {
            $this->webhooksApi = new WebhooksApi();
        }

        return $this->webhooksApi;
    }

    public function strict(): StrictFacade
    {
        if ($this->strictFacade === null) {
            $this->strictFacade = new StrictFacade(
                account: new AccountStrictApi($this->account()),
                users: new UsersStrictApi($this->users()),
                userGroups: new UserGroupsStrictApi($this->userGroups()),
                leads: new LeadsStrictApi($this->leads()),
                calls: new CallsStrictApi($this->calls()),
                customFields: new CustomFieldsStrictApi($this->customFields()),
                scenarios: new ScenariosStrictApi($this->scenarios()),
                scenarioResults: new ScenarioResultsStrictApi($this->scenarioResults()),
                callProjects: new CallProjectsStrictApi($this->callProjects()),
                reports: new ReportsStrictApi($this->reports()),
                webhooks: new WebhooksStrictApi($this->webhooks()),
            );
        }

        return $this->strictFacade;
    }

    public static function withOAuth(
        OAuthCredentials $credentials,
        ?ClientConfig $config = null,
        ?HttpClientInterface $httpClient = null,
    ): self {
        return new self(
            oauthCredentials: $credentials,
            config: $config,
            httpClient: $httpClient,
        );
    }

    public static function withApiKey(
        string $apiKey,
        ?ClientConfig $config = null,
        ?HttpClientInterface $httpClient = null,
    ): self {
        return new self(
            apiKey: $apiKey,
            config: $config,
            httpClient: $httpClient,
        );
    }

    public static function withOAuthAndApiKey(
        OAuthCredentials $credentials,
        string $apiKey,
        ?ClientConfig $config = null,
        ?HttpClientInterface $httpClient = null,
    ): self {
        return new self(
            oauthCredentials: $credentials,
            apiKey: $apiKey,
            config: $config,
            httpClient: $httpClient,
        );
    }

    /**
     * Phase 0 fallback method to call any API endpoint until domain modules are added.
     *
     * @param array<string, scalar|array<array-key, scalar>|null> $query
     * @param array<string, mixed>|null $body
     */
    public function rawRequest(
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
        AuthMode $authMode = AuthMode::OAuth,
    ): ApiResponse {
        return $this->transport->request(
            method: $method,
            path: $path,
            query: $query,
            body: $body,
            authMode: $authMode,
        );
    }
}
