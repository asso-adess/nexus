<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\ListMemberSkills;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Skill\MemberSkillDetails;

final readonly class ListMemberSkillsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<MemberSkillDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
