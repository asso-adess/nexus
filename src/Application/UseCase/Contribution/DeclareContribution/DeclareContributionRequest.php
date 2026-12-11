<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\DeclareContribution;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class DeclareContributionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $missionId,
        public int $minutes,
        public string $description,
    ) {}
}
