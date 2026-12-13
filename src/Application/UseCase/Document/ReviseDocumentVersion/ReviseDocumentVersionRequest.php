<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\ReviseDocumentVersion;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ReviseDocumentVersionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $versionId,
        public string $content,
    ) {}
}
