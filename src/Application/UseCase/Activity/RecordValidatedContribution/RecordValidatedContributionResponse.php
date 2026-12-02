<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\RecordValidatedContribution;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Activity\ActivityLogEntryDetails;

final readonly class RecordValidatedContributionResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ActivityLogEntryDetails $readModel,
    ) {}
}
