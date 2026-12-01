<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\ReviewContribution;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ReviewContributionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $contributionId,
        public string $decision,
    ) {}
}
