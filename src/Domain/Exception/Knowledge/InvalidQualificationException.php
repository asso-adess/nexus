<?php

declare(strict_types=1);

namespace App\Domain\Exception\Knowledge;

use App\Domain\Exception\InvalidDataException;

final class InvalidQualificationException extends InvalidDataException
{
    public static function ownArticle(): self
    {
        return new self('The author of an article cannot validate it: another coordinator must.');
    }

    public static function notADraft(): self
    {
        return new self('Only a draft can be rewritten; ask for changes first.');
    }
}
