<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Document\DocumentEventId;
use App\Domain\ValueObject\Document\DocumentEventKind;
use App\Domain\ValueObject\Document\DocumentId;

/**
 * One step of a document's history: who did what, when, on which version. Added to, never changed
 * nor deleted. A renaming keeps the reference and title it replaces.
 */
final class DocumentEvent
{
    private function __construct(
        private DocumentEventId $id,
        private DocumentId $documentId,
        private DocumentEventKind $kind,
        private ?int $versionNumber,
        private ?string $previousValue,
        private AccountId $actorId,
        private \DateTimeImmutable $occurredAt,
    ) {}

    public static function created(DocumentEventId $id, Document $document, AccountId $actorId, \DateTimeImmutable $now): self
    {
        return new self($id, $document->id(), DocumentEventKind::Created, null, null, $actorId, $now);
    }

    public static function renamed(DocumentEventId $id, Document $document, string $previous, AccountId $actorId, \DateTimeImmutable $now): self
    {
        return new self($id, $document->id(), DocumentEventKind::Renamed, null, $previous, $actorId, $now);
    }

    /**
     * The version reached its current status.
     */
    public static function ofVersion(DocumentEventId $id, DocumentVersion $version, AccountId $actorId, \DateTimeImmutable $now): self
    {
        return new self($id, $version->documentId(), DocumentEventKind::of($version->status()), $version->number(), null, $actorId, $now);
    }

    public function id(): DocumentEventId
    {
        return $this->id;
    }

    public function documentId(): DocumentId
    {
        return $this->documentId;
    }

    public function kind(): DocumentEventKind
    {
        return $this->kind;
    }

    public function versionNumber(): ?int
    {
        return $this->versionNumber;
    }

    public function previousValue(): ?string
    {
        return $this->previousValue;
    }

    public function actorId(): AccountId
    {
        return $this->actorId;
    }

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
