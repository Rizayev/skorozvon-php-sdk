<?php

declare(strict_types=1);

namespace Skorozvon\Exception;

final class WebhookValidationException extends ApiException
{
    public static function becauseInvalidPayload(string $message): self
    {
        return new self('Webhook payload is invalid: ' . $message);
    }
}
