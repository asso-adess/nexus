<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\PublishMission;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class PublishMissionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $projectId,
        public string $title,
        public string $description,
        public string $dueOn,
        public ?string $requiredSkill = null,
    ) {}
}
