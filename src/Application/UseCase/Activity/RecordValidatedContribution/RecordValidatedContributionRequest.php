<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\RecordValidatedContribution;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RecordValidatedContributionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $contributionId,
    ) {}
}
