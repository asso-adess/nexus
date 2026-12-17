<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\DeclareSkill;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class DeclareSkillRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $skillCode,
        public string $level,
    ) {}
}
