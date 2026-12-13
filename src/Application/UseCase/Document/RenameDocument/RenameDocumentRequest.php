<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\RenameDocument;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RenameDocumentRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $documentId,
        public string $reference,
        public string $title,
        public ?string $classification,
    ) {}
}
