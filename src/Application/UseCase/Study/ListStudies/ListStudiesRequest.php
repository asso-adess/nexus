<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\ListStudies;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListStudiesRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
    ) {}
}
