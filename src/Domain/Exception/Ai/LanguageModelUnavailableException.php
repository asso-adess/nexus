<?php

declare(strict_types=1);

namespace App\Domain\Exception\Ai;

use App\Domain\Exception\InvalidDataException;

final class LanguageModelUnavailableException extends InvalidDataException
{
    public static function disabled(): self
    {
        return new self('AI assistance is disabled on this platform; everything else keeps working.');
    }

    public static function failed(): self
    {
        return new self('The AI provider did not answer; try again later.');
    }
}
