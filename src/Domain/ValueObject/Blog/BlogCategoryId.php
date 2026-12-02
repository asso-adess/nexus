<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Blog;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class BlogCategoryId implements IdentifierInterface
{
    use IdentifierTrait;
}
