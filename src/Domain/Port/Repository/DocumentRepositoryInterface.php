<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Document;
use App\Domain\Entity\DocumentEvent;
use App\Domain\Entity\DocumentVersion;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Exception\Document\DocumentVersionNotFoundException;
use App\Domain\ValueObject\Document\DocumentId;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Document\DocumentVersionStatus;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Documents of the structures, their versions and their history (LOT 01, step 6).
 */
interface DocumentRepositoryInterface
{
    public function save(Document $document): void;

    /**
     * @throws DocumentNotFoundException
     */
    public function get(DocumentId $id): Document;

    /**
     * @return list<Document> ordered by reference
     */
    public function ofStructure(StructureId $structureId): array;

    public function saveVersion(DocumentVersion $version): void;

    /**
     * @throws DocumentVersionNotFoundException
     */
    public function getVersion(DocumentVersionId $id): DocumentVersion;

    /**
     * @return list<DocumentVersion> from the most recent number
     */
    public function versionsOf(DocumentId $documentId): array;

    public function findVersion(DocumentId $documentId, DocumentVersionStatus $status): ?DocumentVersion;

    public function addEvent(DocumentEvent $event): void;

    /**
     * @return list<DocumentEvent> from the most recent
     */
    public function eventsOf(DocumentId $documentId): array;
}
