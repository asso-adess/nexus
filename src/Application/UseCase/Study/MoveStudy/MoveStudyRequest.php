<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\MoveStudy;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class MoveStudyRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $studyId,
        public string $transition,
    ) {}
}
