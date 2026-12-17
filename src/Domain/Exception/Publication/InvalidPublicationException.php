<?php

declare(strict_types=1);

namespace App\Domain\Exception\Publication;

use App\Domain\Exception\InvalidDataException;

final class InvalidPublicationException extends InvalidDataException
{
    public static function languageNotOffered(): self
    {
        return new self('This structure does not publish in this language.');
    }

    public static function sameLanguage(): self
    {
        return new self('A translation is written in another language than its source.');
    }

    public static function scheduledInThePast(): self
    {
        return new self('A publication can only be scheduled at a future date.');
    }

    public static function unknownTransition(): self
    {
        return new self('Unknown publication transition.');
    }

    public static function missingScheduleDate(): self
    {
        return new self('A scheduled publication needs a valid date.');
    }

    public static function categoryOfAnotherStructure(): self
    {
        return new self('This category belongs to another structure\'s blog.');
    }

    public static function tooManyTags(int $max): self
    {
        return new self(\sprintf('At most %d tags per article.', $max));
    }
}
