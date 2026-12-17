<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\BlogCategoryView;

final readonly class BlogCategoryOutput
{
    /**
     * @param array<string, string> $names
     */
    public function __construct(
        public string $id,
        public string $slug,
        public string $name,
        public array $names,
    ) {}

    public static function fromReadModel(BlogCategoryView $category): self
    {
        return new self($category->id, $category->slug, $category->name, $category->names);
    }
}
