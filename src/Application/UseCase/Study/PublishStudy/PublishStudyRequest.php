<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\PublishStudy;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class PublishStudyRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $studyId,
        public string $level,
    ) {}
}
