<?php

declare(strict_types=1);

namespace App\Domain\Exception\Ai;

use App\Domain\Exception\ForbiddenException;

/**
 * Only public content whose processing a habilitated person allowed may leave the ecosystem for an
 * AI provider: both are checked before sending, and the request is refused otherwise.
 */
final class ConfidentialContentException extends ForbiddenException
{
    public static function notPublic(): self
    {
        return new self('Only a public article may be sent to an AI provider.');
    }

    public static function processingNotAllowed(): self
    {
        return new self('The processing of this article by an AI provider has not been allowed by an administrator of its structure.');
    }
}
