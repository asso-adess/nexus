<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\ListPendingContributions;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Contribution\ContributionDetails;

final readonly class ListPendingContributionsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<ContributionDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
