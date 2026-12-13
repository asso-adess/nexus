<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Document;
use App\Domain\Entity\DocumentEvent;
use App\Domain\Entity\DocumentVersion;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Exception\Document\DocumentVersionNotFoundException;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\ValueObject\Document\DocumentId;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Document\DocumentVersionStatus;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineDocumentRepository implements DocumentRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Document $document): void
    {
        $this->entityManager->persist($document);
        $this->entityManager->flush();
    }

    public function get(DocumentId $id): Document
    {
        return $this->entityManager->find(Document::class, $id->value()) ?? throw DocumentNotFoundException::withId($id->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Document::class)->findBy(['structureId' => $structureId], ['reference' => 'ASC']);
    }

    public function saveVersion(DocumentVersion $version): void
    {
        $this->entityManager->persist($version);
        $this->entityManager->flush();
    }

    public function getVersion(DocumentVersionId $id): DocumentVersion
    {
        return $this->entityManager->find(DocumentVersion::class, $id->value()) ?? throw DocumentVersionNotFoundException::withId($id->value());
    }

    public function versionsOf(DocumentId $documentId): array
    {
        return $this->entityManager->getRepository(DocumentVersion::class)->findBy(['documentId' => $documentId], ['number' => 'DESC']);
    }

    public function findVersion(DocumentId $documentId, DocumentVersionStatus $status): ?DocumentVersion
    {
        return $this->entityManager->getRepository(DocumentVersion::class)->findOneBy(['documentId' => $documentId, 'status' => $status], ['number' => 'DESC']);
    }

    public function addEvent(DocumentEvent $event): void
    {
        $this->entityManager->persist($event);
        $this->entityManager->flush();
    }

    public function eventsOf(DocumentId $documentId): array
    {
        return $this->entityManager->getRepository(DocumentEvent::class)->findBy(['documentId' => $documentId], ['occurredAt' => 'DESC']);
    }
}
