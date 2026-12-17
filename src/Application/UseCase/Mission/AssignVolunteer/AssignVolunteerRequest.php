<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\AssignVolunteer;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class AssignVolunteerRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $missionId,
        public string $accountId,
    ) {}
}
