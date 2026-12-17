<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\ListStructureMandates;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListStructureMandatesRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
    ) {}
}
