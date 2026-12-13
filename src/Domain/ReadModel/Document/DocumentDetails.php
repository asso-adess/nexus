<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Document;

use App\Domain\Entity\Document;

/**
 * A document as its reader may see it: a member of the structure sees the version in force only;
 * those who manage the documents also see the other versions and the history. `decides`: the
 * reader may approve, bring into force or archive its versions (an administrator of the structure).
 */
final readonly class DocumentDetails
{
    /**
     * @param list<DocumentVersionDetails> $versions from the most recent
     * @param list<DocumentEventDetails>   $history  from the most recent
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $reference,
        public string $title,
        public ?string $classification,
        public \DateTimeImmutable $createdAt,
        public ?DocumentVersionDetails $inForce,
        public array $versions,
        public array $history,
        public bool $managed,
        public bool $decides,
    ) {}

    /**
     * @param list<DocumentVersionDetails> $versions
     * @param list<DocumentEventDetails>   $history
     */
    public static function of(Document $document, ?DocumentVersionDetails $inForce, array $versions, array $history, bool $managed, bool $decides): self
    {
        return new self($document->id()->value(), $document->structureId()->value(), $document->reference()->value(), $document->title()->value(), $document->classification()?->value(), $document->createdAt(), $inForce, $versions, $history, $managed, $decides);
    }
}
