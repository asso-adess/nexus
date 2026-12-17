<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\DeclareSkill;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\MemberSkill;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ReadModel\Skill\MemberSkillDetails;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Skill\MemberSkillId;
use App\Domain\ValueObject\Skill\SkillLevel;

/**
 * A member declares a skill of the referential with a level; declaring it again resets the verification.
 *
 * @implements UseCaseInterface<DeclareSkillRequest, DeclareSkillResponse>
 */
final readonly class DeclareSkillUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private SkillRepositoryInterface $skills,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param DeclareSkillRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     * @throws SkillNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): DeclareSkillResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $skill = $this->skills->getSkillByCode(new Slug($request->skillCode));
        $level = SkillLevel::tryFrom($request->level) ?? throw new InvalidValueException('The level must be beginner, intermediate or expert.');
        $now = $this->clock->now();

        $memberSkill = $this->skills->findMemberSkill($actor->id(), $skill->id());
        if (null === $memberSkill) {
            $memberSkill = new MemberSkill(MemberSkillId::make($this->idGenerator->generate()), $actor->id(), $skill->id(), $level, $now);
        } else {
            $memberSkill->redeclare($level, $now);
        }
        $this->skills->saveMemberSkill($memberSkill);

        return new DeclareSkillResponse(MemberSkillDetails::of($memberSkill, $skill));
    }
}
