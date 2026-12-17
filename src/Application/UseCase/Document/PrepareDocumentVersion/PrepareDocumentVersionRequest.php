<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\PrepareDocumentVersion;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class PrepareDocumentVersionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $documentId,
        public string $content,
    ) {}
}
