<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\ListPendingContributions;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListPendingContributionsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
    ) {}
}
