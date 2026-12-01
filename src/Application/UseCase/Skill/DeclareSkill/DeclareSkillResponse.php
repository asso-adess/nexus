<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\DeclareSkill;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Skill\MemberSkillDetails;

final readonly class DeclareSkillResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MemberSkillDetails $readModel,
    ) {}
}
