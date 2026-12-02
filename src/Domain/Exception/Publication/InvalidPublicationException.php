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

    public static function alreadyPublished(): self
    {
        return new self('This publication is already published.');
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
