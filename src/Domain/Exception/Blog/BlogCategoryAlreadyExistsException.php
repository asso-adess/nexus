<?php

declare(strict_types=1);

namespace App\Domain\Exception\Blog;

use App\Domain\Exception\AlreadyExistException;

final class BlogCategoryAlreadyExistsException extends AlreadyExistException
{
    public static function withSlug(string $slug): self
    {
        return new self(\sprintf('The blog already has a category "%s".', $slug));
    }
}
