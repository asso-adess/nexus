<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\GetMissionStaffing;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mission\MissionStaffing;

final readonly class GetMissionStaffingResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MissionStaffing $readModel,
    ) {}
}
