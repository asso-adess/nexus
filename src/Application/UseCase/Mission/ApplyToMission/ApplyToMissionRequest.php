<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\ApplyToMission;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ApplyToMissionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $missionId,
    ) {}
}
