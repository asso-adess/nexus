<?php

declare(strict_types=1);

namespace App\Domain\Exception\Blog;

use App\Domain\Exception\NotFoundException;

final class BlogCategoryNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Blog category "%s" not found.', $id));
    }

    public static function withTag(string $tag): self
    {
        return new self(\sprintf('No tag "%s" on this site.', $tag));
    }

    public static function withSlug(string $slug): self
    {
        return new self(\sprintf('No blog category "%s" on this site.', $slug));
    }
}
