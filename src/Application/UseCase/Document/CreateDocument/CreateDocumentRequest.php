<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\CreateDocument;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class CreateDocumentRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $reference,
        public string $title,
        public ?string $classification,
        public string $content,
    ) {}
}
