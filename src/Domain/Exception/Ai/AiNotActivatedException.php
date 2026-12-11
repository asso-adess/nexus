<?php

declare(strict_types=1);

namespace App\Domain\Exception\Ai;

use App\Domain\Exception\InvalidDataException;

/**
 * AI processing was not expressly activated for the structure (or it was deactivated).
 */
final class AiNotActivatedException extends InvalidDataException
{
    public static function forStructure(): self
    {
        return new self('AI processing is not activated for this structure: nothing was sent.');
    }
}
