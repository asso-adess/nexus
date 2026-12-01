<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

final readonly class PublicationBoard
{
    /**
     * @param list<string>             $languages    languages the structure publishes in
     * @param list<ManagedPublication> $publications
     * @param list<BlogCategoryView>   $categories   categories of the structure's blog
     */
    public function __construct(
        public string $structureId,
        public string $structureCode,
        public bool $canPublish,
        public array $languages,
        public array $publications,
        public array $categories,
    ) {}
}
