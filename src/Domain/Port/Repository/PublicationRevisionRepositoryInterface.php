<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\PublicationRevision;
use App\Domain\Exception\Publication\PublicationRevisionNotFoundException;
use App\Domain\ValueObject\Publication\PublicationId;

interface PublicationRevisionRepositoryInterface
{
    public function save(PublicationRevision $revision): void;

    /**
     * @throws PublicationRevisionNotFoundException
     */
    public function get(PublicationId $publicationId, int $number): PublicationRevision;

    /**
     * Revisions of a publication, the most recent first.
     *
     * @return list<PublicationRevision>
     */
    public function ofPublication(PublicationId $publicationId): array;

    public function lastNumber(PublicationId $publicationId): int;
}
