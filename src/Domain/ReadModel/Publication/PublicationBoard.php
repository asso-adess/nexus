<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\ReadModel\Media\MediaView;

final readonly class PublicationBoard
{
    /**
     * @param list<string>             $languages    languages the structure publishes in
     * @param list<ManagedPublication> $publications
     * @param list<BlogCategoryView>   $categories   categories of the structure's blog
     * @param list<MediaView>          $media        the structure's media library, the most recent first
     */
    public function __construct(
        public string $structureId,
        public string $structureCode,
        public bool $canPublish,
        public array $languages,
        public array $publications,
        public array $categories,
        public array $media = [],
    ) {}
}
