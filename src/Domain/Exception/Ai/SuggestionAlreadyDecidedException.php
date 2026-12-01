<?php

declare(strict_types=1);

namespace App\Domain\Exception\Ai;

use App\Domain\Exception\InvalidDataException;

final class SuggestionAlreadyDecidedException extends InvalidDataException
{
    public static function create(): self
    {
        return new self('This suggestion has already been accepted or rejected.');
    }
}
