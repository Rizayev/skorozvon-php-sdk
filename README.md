# Skorozvon API Client (PHP)

PHP client for Skorozvon API v2 with full coverage of REST resources, reports, and webhook toolkit.

## Installation

```bash
composer require skorozvon/php-sdk
```

## Quick Start (OAuth2 + Modules)

```php
<?php

use Skorozvon\ApiClient;
use Skorozvon\Auth\OAuthCredentials;
use Skorozvon\DTO\Query\LeadsListQuery;
use Skorozvon\DTO\Request\LeadCreateRequest;

$username = getenv('SKOROZVON_USERNAME') ?: '';
$apiKey = getenv('SKOROZVON_API_KEY') ?: '';
$clientId = getenv('SKOROZVON_CLIENT_ID') ?: '';
$clientSecret = getenv('SKOROZVON_CLIENT_SECRET') ?: '';

$client = ApiClient::withOAuth(
    credentials: new OAuthCredentials(
        username: $username,
        apiKey: $apiKey,
        clientId: $clientId,
        clientSecret: $clientSecret,
    ),
);

$leads = $client->leads()->list(new LeadsListQuery(page: 1, length: 20));
$created = $client->leads()->create(
    LeadCreateRequest::fromArray([
        'name' => 'Test Lead',
        'phones' => ['+79000000000'],
    ])
);
$calls = $client->calls()->list();

var_dump($leads->status, $created->status, $calls->status);
```

## Quick Start (Reports API Key)

```php
<?php

use Skorozvon\ApiClient;
use Skorozvon\DTO\Request\CallsTotalReportRequest;

$reportApiKey = getenv('SKOROZVON_REPORTS_API_KEY') ?: '';
$client = ApiClient::withApiKey($reportApiKey);

$response = $client->reports()->callsTotal(
    new CallsTotalReportRequest(
        startTime: 1704067200,
        endTime: 1704153599,
        page: 1,
        length: 10,
    )
);
```

## Supported Modules

- `auth()` - OAuth token access helper
- `account()` - account balance
- `users()` - users list
- `userGroups()` - list/create/update/add/remove users
- `leads()` - list/get/create/update/delete/bulk delete/import/status
- `calls()` - list/get/recording URL/download
- `customFields()` - CRUD
- `scenarios()` - CRUD
- `scenarioResults()` - CRUD
- `callProjects()` - list/start/stop/complete/assign/update/statistic
- `reports()` - calls_total, managers_employment, export records, generic run
- `webhooks()` - parse, validate, idempotency dedup support

## Fallback

`rawRequest()` is available for custom or future endpoints not yet wrapped by DTO methods.
