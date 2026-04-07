<?php

declare(strict_types=1);

namespace Skorozvon\Tests\Module;

use PHPUnit\Framework\TestCase;
use Skorozvon\Auth\AuthMode;
use Skorozvon\Config\ClientConfig;
use Skorozvon\DTO\Query\CallProjectsListQuery;
use Skorozvon\DTO\Query\CallsListQuery;
use Skorozvon\DTO\Query\LeadsListQuery;
use Skorozvon\DTO\Query\OrderBy;
use Skorozvon\DTO\Query\StandardPaginationQuery;
use Skorozvon\DTO\Request\BulkDeleteRequest;
use Skorozvon\DTO\Request\CallsTotalReportRequest;
use Skorozvon\DTO\Request\CustomFieldRequest;
use Skorozvon\DTO\Request\LeadCreateRequest;
use Skorozvon\DTO\Request\LeadsImportRequest;
use Skorozvon\DTO\Request\LeadUpdateRequest;
use Skorozvon\DTO\Request\ManagersEmploymentReportRequest;
use Skorozvon\DTO\Request\RecordsExportRequest;
use Skorozvon\DTO\Request\ScenarioRequest;
use Skorozvon\DTO\Request\ScenarioResultRequest;
use Skorozvon\DTO\Request\UserGroupCreateRequest;
use Skorozvon\DTO\Request\UserGroupUpdateRequest;
use Skorozvon\Http\HttpResponse;
use Skorozvon\Module\AccountApi;
use Skorozvon\Module\CallProjectsApi;
use Skorozvon\Module\CallsApi;
use Skorozvon\Module\CustomFieldsApi;
use Skorozvon\Module\LeadsApi;
use Skorozvon\Module\ReportsApi;
use Skorozvon\Module\ScenarioResultsApi;
use Skorozvon\Module\ScenariosApi;
use Skorozvon\Module\UserGroupsApi;
use Skorozvon\Module\UsersApi;
use Skorozvon\Tests\Support\FakeHttpClient;
use Skorozvon\Tests\Support\StaticAccessTokenProvider;
use Skorozvon\Tests\Support\TestTransportFactory;

final class ModuleRequestRoutingTest extends TestCase
{
    public function testAccountUsersAndUserGroupsRouting(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses($this->successResponses(7));
        $transport = TestTransportFactory::create($http);

        $account = new AccountApi($transport);
        $users = new UsersApi($transport);
        $groups = new UserGroupsApi($transport);

        $account->balance();
        $users->list(new StandardPaginationQuery(page: 2, length: 5));
        $groups->list();
        $groups->create(new UserGroupCreateRequest('Sales', [1, 2]));
        $groups->update(42, new UserGroupUpdateRequest('Sales Team'));
        $groups->addUsers(42, [3, 4]);
        $groups->removeUsers(42, [4]);

        $requests = $http->requests();
        self::assertSame('GET', $requests[0]->method);
        self::assertStringEndsWith('/api/v2/account/balance', $requests[0]->url);
        self::assertStringContainsString('/api/v2/users?page=2&length=5', $requests[1]->url);
        self::assertStringEndsWith('/api/v2/user_groups', $requests[2]->url);
        self::assertSame('{"title":"Sales","user_ids":[1,2]}', $requests[3]->body);
        self::assertStringEndsWith('/api/v2/user_groups/42', $requests[4]->url);
        self::assertStringEndsWith('/api/v2/user_groups/42/add_users', $requests[5]->url);
        self::assertStringEndsWith('/api/v2/user_groups/42/remove_users', $requests[6]->url);
    }

    public function testLeadsAndCallsRouting(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses($this->successResponses(13));
        $transport = TestTransportFactory::create($http);

        $leads = new LeadsApi($transport);
        $calls = new CallsApi(
            transport: $transport,
            config: new ClientConfig(baseUrl: 'https://api.skorozvon.ru'),
            accessTokenProvider: new StaticAccessTokenProvider('oauth-runtime-token'),
        );

        $leads->list(new LeadsListQuery(page: 3, length: 20, callProjectId: 10, withAmocrm: true, order: new OrderBy('leads.id', 'desc')));
        $leads->get(100, withAmocrm: true);
        $leads->create(LeadCreateRequest::fromArray(['name' => 'Lead 1', 'phones' => ['+79000000000']]));
        $leads->update(100, LeadUpdateRequest::fromArray(['name' => 'Lead 1 Updated']));
        $leads->delete(100);
        $leads->bulkDelete(new BulkDeleteRequest([10, 11]));
        $leads->getBulkDeleteStatus(700);
        $leads->import(new LeadsImportRequest(callProjectId: 7, data: [['name' => 'A', 'phones' => ['+7900']]]));
        $leads->getImportStatus(123);
        $leads->listByStoredFileId(555);

        $calls->list(new CallsListQuery(startTime: 1700000000, organizationId: 7, sortByStart: true, sortDirection: 'DESC'));
        $calls->get(44);
        $recordingUrl = $calls->getRecordingUrl(44);
        self::assertSame('https://api.skorozvon.ru/api/v2/calls/44.mp3?access_token=oauth-runtime-token', $recordingUrl);
        $calls->downloadRecording(44);

        $requests = $http->requests();
        self::assertStringContainsString('/api/v2/leads?page=3&length=20&call_project_id=10&with_amocrm=1', $requests[0]->url);
        self::assertStringEndsWith('/api/v2/leads/100?with_amocrm=1', $requests[1]->url);
        self::assertStringEndsWith('/api/v2/leads', $requests[2]->url);
        self::assertStringEndsWith('/api/v2/leads/100', $requests[3]->url);
        self::assertSame('DELETE', $requests[4]->method);
        self::assertStringEndsWith('/api/v2/leads/bulk_deletes', $requests[5]->url);
        self::assertStringEndsWith('/api/v2/bulk_deletes/700', $requests[6]->url);
        self::assertStringEndsWith('/api/v2/leads/import', $requests[7]->url);
        self::assertStringEndsWith('/api/v2/leads/import/123', $requests[8]->url);
        self::assertStringContainsString('/api/v2/leads?stored_file_id=555', $requests[9]->url);
        self::assertStringContainsString('/api/v2/calls?start_time=1700000000&organization_id=7&sort_by_start=1&sort_direction=DESC', $requests[10]->url);
        self::assertStringEndsWith('/api/v2/calls/44', $requests[11]->url);
        self::assertStringEndsWith('/api/v2/calls/44.mp3?access_token=oauth-runtime-token', $requests[12]->url);
    }

    public function testExtendedModulesRouting(): void
    {
        $http = new FakeHttpClient();
        $http->queueResponses($this->successResponses(25));
        $transport = TestTransportFactory::create($http);

        $customFields = new CustomFieldsApi($transport);
        $scenarios = new ScenariosApi($transport);
        $scenarioResults = new ScenarioResultsApi($transport);
        $callProjects = new CallProjectsApi($transport);
        $reports = new ReportsApi($transport);

        $customFields->list();
        $customFields->create(CustomFieldRequest::fromArray(['title' => 'CF']));
        $customFields->update(8, CustomFieldRequest::fromArray(['title' => 'CF2']));
        $customFields->delete(8);

        $scenarios->list();
        $scenarios->create(ScenarioRequest::fromArray(['name' => 'Script']));
        $scenarios->get(9);
        $scenarios->update(9, ScenarioRequest::fromArray(['name' => 'Script v2']));
        $scenarios->delete(9);

        $scenarioResults->list(9);
        $scenarioResults->create(9, ScenarioResultRequest::fromArray(['name' => 'Success']));
        $scenarioResults->get(9, 2);
        $scenarioResults->update(9, 2, ScenarioResultRequest::fromArray(['name' => 'Updated']));
        $scenarioResults->delete(9, 2);

        $callProjects->list(new CallProjectsListQuery('call'));
        $callProjects->start(22);
        $callProjects->stop(22);
        $callProjects->complete(22);
        $callProjects->assignLeads(22, [1, 2]);
        $callProjects->updateLeads(22, ['1' => 'completed']);
        $callProjects->statistic(22);

        $reports->callsTotal(new CallsTotalReportRequest(startTime: 1700000000, endTime: 1700003600), AuthMode::ApiKey);
        $reports->managersEmployment(new ManagersEmploymentReportRequest(page: 1, limit: 2), AuthMode::ApiKey);
        $reports->exportRecords('calls_total', new RecordsExportRequest(startTime: 1700000000, endTime: 1700003600), AuthMode::ApiKey);
        $reports->run('calls_total', ['page' => 1], AuthMode::ApiKey);

        $requests = $http->requests();
        self::assertStringEndsWith('/api/v2/custom_fields', $requests[0]->url);
        self::assertStringEndsWith('/api/v2/custom_fields', $requests[1]->url);
        self::assertStringEndsWith('/api/v2/custom_fields/8', $requests[2]->url);
        self::assertStringEndsWith('/api/v2/custom_fields/8', $requests[3]->url);
        self::assertStringEndsWith('/api/v2/scenarios', $requests[4]->url);
        self::assertStringEndsWith('/api/v2/scenarios', $requests[5]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9', $requests[6]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9', $requests[7]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9', $requests[8]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9/results', $requests[9]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9/results', $requests[10]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9/results/2', $requests[11]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9/results/2', $requests[12]->url);
        self::assertStringEndsWith('/api/v2/scenarios/9/results/2', $requests[13]->url);
        self::assertStringEndsWith('/api/v2/call_projects?type=call', $requests[14]->url);
        self::assertStringEndsWith('/api/v2/call_projects/22/start', $requests[15]->url);
        self::assertStringEndsWith('/api/v2/call_projects/22/stop', $requests[16]->url);
        self::assertStringEndsWith('/api/v2/call_projects/22/complete', $requests[17]->url);
        self::assertStringEndsWith('/api/v2/call_projects/22/assign_leads', $requests[18]->url);
        self::assertStringEndsWith('/api/v2/call_projects/22/update_leads', $requests[19]->url);
        self::assertStringEndsWith('/api/v2/call_projects/22/statistic', $requests[20]->url);
        self::assertStringEndsWith('/api/reports/calls_total.json', $requests[21]->url);
        self::assertStringEndsWith('/api/reports/managers_employment.json', $requests[22]->url);
        self::assertStringEndsWith('/api/reports/calls_total/records', $requests[23]->url);
        self::assertStringEndsWith('/api/reports/calls_total.json', $requests[24]->url);
    }

    /**
     * @return list<HttpResponse>
     */
    private function successResponses(int $count): array
    {
        $responses = [];
        for ($i = 0; $i < $count; $i++) {
            $responses[] = new HttpResponse(
                status: 200,
                body: '{"data":[]}',
                headers: ['content-type' => 'application/json'],
            );
        }

        return $responses;
    }
}
