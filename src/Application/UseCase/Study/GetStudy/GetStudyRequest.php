<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\GetStudy;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetStudyRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $studyId,
    ) {}
}
