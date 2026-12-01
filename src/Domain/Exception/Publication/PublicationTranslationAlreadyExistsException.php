<?php

declare(strict_types=1);

namespace App\Domain\Exception\Publication;

use App\Domain\Exception\AlreadyExistException;

final class PublicationTranslationAlreadyExistsException extends AlreadyExistException
{
    public static function inLanguage(string $language): self
    {
        return new self(\sprintf('This article is already translated in "%s".', $language));
    }
}
