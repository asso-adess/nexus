<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Publication;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\ValueObject\Publication\PublicationFilter;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

interface PublicationRepositoryInterface
{
    /**
     * @throws PublicationSlugAlreadyUsedException
     */
    public function save(Publication $publication): void;

    /**
     * @throws PublicationNotFoundException
     */
    public function get(PublicationId $id): Publication;

    /**
     * Every publication of a structure, the most recent first.
     *
     * @return list<Publication>
     */
    public function ofStructure(StructureId $structureId): array;

    /**
     * Published items of a structure in a language, the most recently published first.
     *
     * @return list<Publication>
     */
    public function published(StructureId $structureId, LanguageCode $language, ?PublicationFilter $filter = null, int $limit = 50): array;

    /**
     * Other published articles of the same site sharing the category or a tag of this one, the most
     * recently published first.
     *
     * @return list<Publication>
     */
    public function related(Publication $publication, int $limit = 3): array;

    /**
     * Whether another publication of the site (structure and language) already uses this slug.
     */
    public function slugTaken(StructureId $structureId, LanguageCode $language, Slug $slug, ?PublicationId $except = null): bool;

    /**
     * The published article of a site with this slug.
     *
     * @throws PublicationNotFoundException
     */
    public function getPublishedBySlug(StructureId $structureId, LanguageCode $language, Slug $slug): Publication;

    /**
     * Published items of a structure in all its languages, the most recently published first.
     *
     * @return list<Publication>
     */
    public function publishedOfStructure(StructureId $structureId): array;
}
