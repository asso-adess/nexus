<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\GetMissionStaffing;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetMissionStaffingRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $missionId,
    ) {}
}
