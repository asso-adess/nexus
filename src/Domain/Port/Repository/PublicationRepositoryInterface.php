<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Publication;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Structure\StructureId;

interface PublicationRepositoryInterface
{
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
    public function published(StructureId $structureId, LanguageCode $language, int $limit = 50): array;
}
