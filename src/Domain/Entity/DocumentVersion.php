<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Document\InvalidDocumentChangeException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Document\DocumentId;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Document\DocumentVersionStatus;
use App\Domain\ValueObject\Shared\Text;

/**
 * One version of a document: a numbered text that only changes while it is preparatory. Once
 * approved it is frozen; it is then brought into force (which gives its effective date), replaced
 * by a later version, or archived. Acceptances and signatures will refer to a precise version.
 */
final class DocumentVersion
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;
    private DocumentVersionStatus $status = DocumentVersionStatus::Preparatory;
    private ?AccountId $approvedBy = null;
    private ?\DateTimeImmutable $effectiveFrom = null;
    /** @var list<string> identifiers of the accounts that wrote the text: its author, then whoever rewrote it */
    private array $writers;

    public function __construct(
        private DocumentVersionId $id,
        private DocumentId $documentId,
        private int $number,
        private Text $content,
        private AccountId $authorId,
        private \DateTimeImmutable $createdAt,
    ) {
        $this->writers = [$authorId->value()];
    }

    /**
     * @throws InvalidDocumentChangeException when the version is no longer preparatory
     */
    public function revise(Text $content, AccountId $by): void
    {
        if (DocumentVersionStatus::Preparatory !== $this->status) {
            throw InvalidDocumentChangeException::frozen();
        }
        $this->content = $content;
        if (!$this->wasWrittenBy($by)) {
            $this->writers[] = $by->value();
        }
    }

    /**
     * Whether the account wrote or rewrote the text: then it may not approve it.
     */
    public function wasWrittenBy(AccountId $account): bool
    {
        return \in_array($account->value(), $this->writers, true);
    }

    /**
     * @throws InvalidDocumentChangeException
     */
    public function approve(AccountId $by): void
    {
        $this->moveTo(DocumentVersionStatus::Approved);
        $this->approvedBy = $by;
    }

    /**
     * @throws InvalidDocumentChangeException
     */
    public function bringIntoForce(\DateTimeImmutable $now): void
    {
        $this->moveTo(DocumentVersionStatus::InForce);
        $this->effectiveFrom = $now;
    }

    /**
     * A later version came into force.
     *
     * @throws InvalidDocumentChangeException
     */
    public function replace(): void
    {
        $this->moveTo(DocumentVersionStatus::Replaced);
    }

    /**
     * @throws InvalidDocumentChangeException
     */
    public function archive(): void
    {
        $this->moveTo(DocumentVersionStatus::Archived);
    }

    /**
     * @throws InvalidDocumentChangeException
     */
    private function moveTo(DocumentVersionStatus $status): void
    {
        $allowed = match ($this->status) {
            DocumentVersionStatus::Preparatory => [DocumentVersionStatus::Approved, DocumentVersionStatus::Archived],
            DocumentVersionStatus::Approved => [DocumentVersionStatus::InForce, DocumentVersionStatus::Archived],
            DocumentVersionStatus::InForce => [DocumentVersionStatus::Replaced, DocumentVersionStatus::Archived],
            DocumentVersionStatus::Replaced, DocumentVersionStatus::Archived => [],
        };
        if (!\in_array($status, $allowed, true)) {
            throw InvalidDocumentChangeException::transition($this->status->value, $status->value);
        }
        $this->status = $status;
    }

    public function id(): DocumentVersionId
    {
        return $this->id;
    }

    public function documentId(): DocumentId
    {
        return $this->documentId;
    }

    public function number(): int
    {
        return $this->number;
    }

    public function content(): Text
    {
        return $this->content;
    }

    public function authorId(): AccountId
    {
        return $this->authorId;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function status(): DocumentVersionStatus
    {
        return $this->status;
    }

    public function approvedBy(): ?AccountId
    {
        return $this->approvedBy;
    }

    public function effectiveFrom(): ?\DateTimeImmutable
    {
        return $this->effectiveFrom;
    }
}
