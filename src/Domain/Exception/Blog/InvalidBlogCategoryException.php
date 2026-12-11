<?php

declare(strict_types=1);

namespace App\Domain\Exception\Blog;

use App\Domain\Exception\InvalidDataException;

final class InvalidBlogCategoryException extends InvalidDataException
{
    public static function languageNotOffered(string $language): self
    {
        return new self(\sprintf('This structure does not publish in "%s": the category cannot be named in it.', $language));
    }
}
