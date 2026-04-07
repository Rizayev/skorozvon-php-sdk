<?php

declare(strict_types=1);

namespace Skorozvon\Strict;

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

final readonly class StrictFacade
{
    public function __construct(
        private AccountStrictApi $account,
        private UsersStrictApi $users,
        private UserGroupsStrictApi $userGroups,
        private LeadsStrictApi $leads,
        private CallsStrictApi $calls,
        private CustomFieldsStrictApi $customFields,
        private ScenariosStrictApi $scenarios,
        private ScenarioResultsStrictApi $scenarioResults,
        private CallProjectsStrictApi $callProjects,
        private ReportsStrictApi $reports,
        private WebhooksStrictApi $webhooks,
    ) {}

    public function account(): AccountStrictApi
    {
        return $this->account;
    }

    public function users(): UsersStrictApi
    {
        return $this->users;
    }

    public function userGroups(): UserGroupsStrictApi
    {
        return $this->userGroups;
    }

    public function leads(): LeadsStrictApi
    {
        return $this->leads;
    }

    public function calls(): CallsStrictApi
    {
        return $this->calls;
    }

    public function customFields(): CustomFieldsStrictApi
    {
        return $this->customFields;
    }

    public function scenarios(): ScenariosStrictApi
    {
        return $this->scenarios;
    }

    public function scenarioResults(): ScenarioResultsStrictApi
    {
        return $this->scenarioResults;
    }

    public function callProjects(): CallProjectsStrictApi
    {
        return $this->callProjects;
    }

    public function reports(): ReportsStrictApi
    {
        return $this->reports;
    }

    public function webhooks(): WebhooksStrictApi
    {
        return $this->webhooks;
    }
}
