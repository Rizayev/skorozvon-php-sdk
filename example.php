<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Skorozvon\ApiClient;
use Skorozvon\Auth\OAuthCredentials;
use Skorozvon\DTO\Query\LeadsListQuery;
use Skorozvon\DTO\Request\LeadCreateRequest;
use Skorozvon\Exception\ApiException;

$client = ApiClient::withOAuth(
    credentials: new OAuthCredentials(
        username: getenv('SKOROZVON_USERNAME') ?: '',
        apiKey: getenv('SKOROZVON_API_KEY') ?: '',
        clientId: getenv('SKOROZVON_CLIENT_ID') ?: '',
        clientSecret: getenv('SKOROZVON_CLIENT_SECRET') ?: '',
    ),
);

try {
    $leads = $client->leads()->list(new LeadsListQuery(page: 1, length: 10));
    echo 'Leads status: ' . $leads->status . PHP_EOL;

    // Be careful: this call creates a real lead in your account.
    // $created = $client->leads()->create(
    //     LeadCreateRequest::fromArray([
    //         'name' => 'Example Lead',
    //         'phones' => ['+79000000000'],
    //     ])
    // );
    // echo 'Create status: ' . $created->status . PHP_EOL;

    $calls = $client->calls()->list();
    echo 'Calls status: ' . $calls->status . PHP_EOL;
} catch (ApiException $e) {
    echo 'API error: ' . $e->getMessage() . PHP_EOL;
}
