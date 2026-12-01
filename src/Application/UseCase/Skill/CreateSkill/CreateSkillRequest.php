<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\CreateSkill;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class CreateSkillRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $code,
        public string $labelFr,
        public string $labelEn,
    ) {}
}
