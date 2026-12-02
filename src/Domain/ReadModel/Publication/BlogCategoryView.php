<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\Entity\BlogCategory;
use App\Domain\ValueObject\Shared\LanguageCode;

final readonly class BlogCategoryView
{
    /**
     * @param array<string, string> $names name by language
     */
    public function __construct(
        public string $id,
        public string $slug,
        public string $name,
        public array $names,
    ) {}

    public static function of(BlogCategory $category, LanguageCode $language): self
    {
        return new self($category->id()->value(), $category->slug()->value(), $category->nameIn($language), $category->names()->toArray());
    }
}
