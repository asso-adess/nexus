<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Blog\BlogCategoryId;

/**
 * @extends AbstractIdentifierType<BlogCategoryId>
 */
final class BlogCategoryIdType extends AbstractIdentifierType
{
    protected function create(string $value): BlogCategoryId
    {
        return BlogCategoryId::make($value);
    }
}
