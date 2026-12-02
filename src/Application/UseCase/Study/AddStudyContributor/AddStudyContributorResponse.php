<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\AddStudyContributor;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Study\StudyDetails;

final readonly class AddStudyContributorResponse implements UseCaseResponseInterface
{
    public function __construct(
        public StudyDetails $readModel,
    ) {}
}
