<?php

declare(strict_types=1);

namespace Skorozvon\Auth;

enum AuthMode: string
{
    case OAuth = 'oauth';
    case ApiKey = 'api_key';
    case None = 'none';
}
