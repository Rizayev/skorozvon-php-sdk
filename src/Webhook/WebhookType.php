<?php

declare(strict_types=1);

namespace Skorozvon\Webhook;

enum WebhookType: string
{
    case CallResult = 'call_result';
    case FormResponse = 'form_response';
    case CallProjectCaseFailed = 'call_project_case_failed';
}
