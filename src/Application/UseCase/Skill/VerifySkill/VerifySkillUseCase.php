<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\VerifySkill;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Skill\InvalidSkillVerificationException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ReadModel\Skill\MemberSkillDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Skill\MemberSkillId;

/**
 * A coordinator of a structure the member belongs to verifies a declared skill.
 *
 * @implements UseCaseInterface<VerifySkillRequest, VerifySkillResponse>
 */
final readonly class VerifySkillUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private SkillRepositoryInterface $skills,
        private ClockInterface $clock,
    ) {}

    /**
     * @param VerifySkillRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws SkillNotFoundException
     * @throws InvalidSkillVerificationException
     */
    public function execute(UseCaseRequestInterface $request): VerifySkillResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $memberSkill = $this->skills->getMemberSkill(MemberSkillId::make($request->memberSkillId));
        } catch (InvalidValueException) {
            throw SkillNotFoundException::memberSkill($request->memberSkillId);
        }
        if (!$actor->id()->equals($memberSkill->accountId()) && !$this->accessControl->supervises($actor, $memberSkill->accountId())) {
            throw ActionNotAllowedException::missingRole(HabilitationRole::Coordinator->value);
        }
        $memberSkill->verify($actor->id(), $this->clock->now());
        $this->skills->saveMemberSkill($memberSkill);

        return new VerifySkillResponse(MemberSkillDetails::of($memberSkill, $this->skills->getSkill($memberSkill->skillId())));
    }
}
