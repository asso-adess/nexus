<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Document\DocumentId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A document of a structure (charter, agreement, terms...: LOT 01, step 6, DOC-01). Its identifier
 * is stable; its reference ("CH-01"), title and classification are plain fields that can change,
 * and no rule relies on them. Its text lives in versions.
 */
final class Document
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;
    private int $lastVersionNumber = 0;
    private ?int $inForceVersionNumber = null;

    public function __construct(
        private DocumentId $id,
        private StructureId $structureId,
        private Label $reference,
        private Label $title,
        private ?Label $classification,
        private AccountId $createdBy,
        private \DateTimeImmutable $createdAt,
    ) {}

    public function rename(Label $reference, Label $title, ?Label $classification): void
    {
        $this->reference = $reference;
        $this->title = $title;
        $this->classification = $classification;
    }

    /**
     * The number of the next version. Taking it changes the document, so two versions prepared at
     * the same moment cannot both be saved (ADR 0024).
     */
    public function takeNextVersionNumber(): int
    {
        return ++$this->lastVersionNumber;
    }

    public function versionBroughtIntoForce(int $number): void
    {
        $this->inForceVersionNumber = $number;
    }

    public function versionLeftForce(int $number): void
    {
        if ($this->inForceVersionNumber === $number) {
            $this->inForceVersionNumber = null;
        }
    }

    public function id(): DocumentId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function reference(): Label
    {
        return $this->reference;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function classification(): ?Label
    {
        return $this->classification;
    }

    public function createdBy(): AccountId
    {
        return $this->createdBy;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function lastVersionNumber(): int
    {
        return $this->lastVersionNumber;
    }

    public function inForceVersionNumber(): ?int
    {
        return $this->inForceVersionNumber;
    }
}
