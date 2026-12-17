<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Publication;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Publication\PublicationTranslationAlreadyExistsException;
use App\Domain\ValueObject\Publication\PublicationFilter;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Shared\CountryCode;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

interface PublicationRepositoryInterface
{
    /**
     * @throws PublicationSlugAlreadyUsedException
     * @throws PublicationTranslationAlreadyExistsException
     */
    public function save(Publication $publication): void;

    /**
     * The other translations of an article (any status), by language; only those online at this
     * date when one is given.
     *
     * @return list<Publication>
     */
    public function translations(Publication $publication, ?\DateTimeImmutable $onlineAt = null): array;

    /**
     * Articles online at this date on the sites of every structure, the most recent first.
     *
     * @return list<Publication>
     */
    public function network(\DateTimeImmutable $now, ?CountryCode $country = null, ?LanguageCode $language = null, int $limit = 50): array;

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
     * Articles of a structure online in a language at this date (published, or scheduled and due),
     * the most recently published first.
     *
     * @return list<Publication>
     */
    public function published(StructureId $structureId, LanguageCode $language, \DateTimeImmutable $now, ?PublicationFilter $filter = null, int $limit = 50, int $offset = 0): array;

    /**
     * How many articles of the site are online at this date, narrowed by the filter.
     */
    public function countPublished(StructureId $structureId, LanguageCode $language, \DateTimeImmutable $now, ?PublicationFilter $filter = null): int;

    /**
     * Other published articles of the same site sharing the category or a tag of this one, the most
     * recently published first.
     *
     * @return list<Publication>
     */
    public function related(Publication $publication, \DateTimeImmutable $now, int $limit = 3): array;

    /**
     * Whether another publication of the site (structure and language) already uses this slug.
     */
    public function slugTaken(StructureId $structureId, LanguageCode $language, Slug $slug, ?PublicationId $except = null): bool;

    /**
     * The article of a site online at this date with this slug.
     *
     * @throws PublicationNotFoundException
     */
    public function getPublishedBySlug(StructureId $structureId, LanguageCode $language, Slug $slug, \DateTimeImmutable $now): Publication;

    /**
     * Articles of a structure online at this date in all its languages, the most recently published first.
     *
     * @return list<Publication>
     */
    public function publishedOfStructure(StructureId $structureId, \DateTimeImmutable $now): array;

    /**
     * Scheduled articles whose date is reached, to be marked published.
     *
     * @return list<Publication>
     */
    public function dueScheduled(\DateTimeImmutable $now): array;
}
