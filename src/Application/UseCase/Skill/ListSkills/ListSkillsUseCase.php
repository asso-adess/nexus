<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\ListSkills;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Skill;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ReadModel\Skill\SkillDetails;

/**
 * @implements UseCaseInterface<ListSkillsRequest, ListSkillsResponse>
 */
final readonly class ListSkillsUseCase implements UseCaseInterface
{
    public function __construct(
        private SkillRepositoryInterface $skills,
    ) {}

    /**
     * @param ListSkillsRequest $request
     */
    public function execute(UseCaseRequestInterface $request): ListSkillsResponse
    {
        return new ListSkillsResponse(array_map(static fn (Skill $skill): SkillDetails => SkillDetails::fromSkill($skill), $this->skills->allSkills()));
    }
}
