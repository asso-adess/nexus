<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\CreateBlogCategory;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class CreateBlogCategoryRequest implements UseCaseRequestInterface
{
    /**
     * @param array<string, string> $names name by language
     */
    public function __construct(
        public string $actorId,
        public string $structureId,
        public array $names,
        public ?string $slug = null,
    ) {}
}
