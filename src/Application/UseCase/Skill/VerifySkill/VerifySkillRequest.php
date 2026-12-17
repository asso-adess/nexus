<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\VerifySkill;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class VerifySkillRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $memberSkillId,
    ) {}
}
