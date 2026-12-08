<?php

declare(strict_types=1);

namespace App\Domain\Exception\Ai;

use App\Domain\Exception\ForbiddenException;

/**
 * Only public content may leave the ecosystem for an AI provider: the diffusion level of
 * anything else is checked before sending, and the request is refused.
 */
final class ConfidentialContentException extends ForbiddenException
{
    public static function notPublic(): self
    {
        return new self('Only a public article may be sent to an AI provider.');
    }
}
