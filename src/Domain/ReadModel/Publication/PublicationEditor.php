<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * Everything needed to revise a publication: its content, its versions and the categories it can
 * be filed in.
 */
final readonly class PublicationEditor
{
    /**
     * @param list<RevisionView>     $revisions  the most recent first
     * @param list<BlogCategoryView> $categories
     */
    public function __construct(
        public string $structureCode,
        public ManagedPublication $managed,
        public array $revisions,
        public array $categories,
    ) {}
}
