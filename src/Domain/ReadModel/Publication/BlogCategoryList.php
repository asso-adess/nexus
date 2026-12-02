<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

final readonly class BlogCategoryList
{
    /**
     * @param list<BlogCategoryView> $categories
     */
    public function __construct(
        public string $structureId,
        public array $categories,
    ) {}
}
