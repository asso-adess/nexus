<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\WriteStudyAnalysis;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Study\StudyDetails;

final readonly class WriteStudyAnalysisResponse implements UseCaseResponseInterface
{
    public function __construct(
        public StudyDetails $readModel,
    ) {}
}
