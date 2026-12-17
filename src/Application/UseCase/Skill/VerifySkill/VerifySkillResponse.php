<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\VerifySkill;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Skill\MemberSkillDetails;

final readonly class VerifySkillResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MemberSkillDetails $readModel,
    ) {}
}
