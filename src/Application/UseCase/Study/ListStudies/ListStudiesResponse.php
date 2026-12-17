<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\ListStudies;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Study\StudyBoard;

final readonly class ListStudiesResponse implements UseCaseResponseInterface
{
    public function __construct(
        public StudyBoard $readModel,
    ) {}
}
