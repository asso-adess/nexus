<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\RemindDueMissions;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Preference\RunReport;

final readonly class RemindDueMissionsResponse implements UseCaseResponseInterface
{
    public function __construct(
        public RunReport $readModel,
    ) {}
}
