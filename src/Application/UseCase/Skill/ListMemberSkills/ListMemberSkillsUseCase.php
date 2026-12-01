<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\ListMemberSkills;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\MemberSkill;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ReadModel\Skill\MemberSkillDetails;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * The skills of a member: visible to the member and to the coordinators of their structures.
 *
 * @implements UseCaseInterface<ListMemberSkillsRequest, ListMemberSkillsResponse>
 */
final readonly class ListMemberSkillsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private SkillRepositoryInterface $skills,
    ) {}

    /**
     * @param ListMemberSkillsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws SkillNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListMemberSkillsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $member = AccountId::make($request->accountId);
        } catch (InvalidValueException) {
            throw ActionNotAllowedException::missingRole(HabilitationRole::Coordinator->value);
        }
        if (!$actor->id()->equals($member) && !$this->accessControl->supervises($actor, $member)) {
            throw ActionNotAllowedException::missingRole(HabilitationRole::Coordinator->value);
        }

        return new ListMemberSkillsResponse(array_map(
            fn (MemberSkill $memberSkill): MemberSkillDetails => MemberSkillDetails::of($memberSkill, $this->skills->getSkill($memberSkill->skillId())),
            $this->skills->skillsOf($member),
        ));
    }
}
