<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\OpenStudy;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class OpenStudyRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $title,
        public string $problem,
    ) {}
}
