<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\CreateSkill;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Skill\SkillDetails;

final readonly class CreateSkillResponse implements UseCaseResponseInterface
{
    public function __construct(
        public SkillDetails $readModel,
    ) {}
}
