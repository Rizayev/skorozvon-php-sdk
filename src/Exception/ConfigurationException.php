<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class ConfigurationException extends ApiException
{
    public static function becauseOAuthIsNotConfigured(): self
    {
        return new self('OAuth credentials are not configured for this client.');
    }
}
