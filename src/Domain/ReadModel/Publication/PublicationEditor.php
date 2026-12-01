<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\ReadModel\Media\MediaView;

/**
 * Everything needed to revise a publication: its content, its versions and the categories it can
 * be filed in.
 */
final readonly class PublicationEditor
{
    /**
     * @param list<RevisionView>     $revisions  the most recent first
     * @param list<BlogCategoryView> $categories
     * @param list<MediaView>        $media      the structure's media library, the most recent first
     */
    public function __construct(
        public string $structureCode,
        public ManagedPublication $managed,
        public array $revisions,
        public array $categories,
        public array $media = [],
    ) {}
}
