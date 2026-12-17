<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\DeclareContribution;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Contribution\ContributionDetails;

final readonly class DeclareContributionResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ContributionDetails $readModel,
    ) {}
}
