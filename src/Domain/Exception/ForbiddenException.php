<?php

declare(strict_types=1);

namespace App\Domain\Exception;

/**
 * The actor is known but has no right to perform the action (authorisation
 * inside a structure, platform administration...).
 *
 * Translated into a 403 at the HTTP boundary (config/packages/api_platform.yaml).
 */
abstract class ForbiddenException extends DomainException
{
}
