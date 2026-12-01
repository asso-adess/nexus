<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\PublishMission;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mission\MissionDetails;

final readonly class PublishMissionResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MissionDetails $readModel,
    ) {}
}
