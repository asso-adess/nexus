<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\ListStructureDocuments;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListStructureDocumentsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
    ) {}
}
