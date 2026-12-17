<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document;

use App\Domain\ReadModel\Document\DocumentDetails;

final readonly class DocumentOutput
{
    /**
     * @param list<DocumentVersionOutput> $versions
     * @param list<DocumentEventOutput>   $history
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $reference,
        public string $title,
        public ?string $classification,
        public string $createdAt,
        public ?DocumentVersionOutput $inForce,
        public array $versions,
        public array $history,
    ) {}

    public static function fromReadModel(DocumentDetails $document): self
    {
        return new self(
            $document->id,
            $document->structureId,
            $document->reference,
            $document->title,
            $document->classification,
            $document->createdAt->format(\DATE_ATOM),
            null === $document->inForce ? null : DocumentVersionOutput::fromReadModel($document->inForce),
            array_map(DocumentVersionOutput::fromReadModel(...), $document->versions),
            array_map(DocumentEventOutput::fromReadModel(...), $document->history),
        );
    }
}
