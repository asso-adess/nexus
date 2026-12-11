<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\MemberSkill;
use App\Domain\Entity\Skill;
use App\Domain\Exception\Skill\SkillAlreadyExistsException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Skill\MemberSkillId;
use App\Domain\ValueObject\Skill\SkillId;

/**
 * The skills referential and the skills declared by members.
 */
interface SkillRepositoryInterface
{
    /**
     * @throws SkillAlreadyExistsException
     */
    public function saveSkill(Skill $skill): void;

    /**
     * @throws SkillNotFoundException
     */
    public function getSkillByCode(Slug $code): Skill;

    /**
     * @throws SkillNotFoundException
     */
    public function getSkill(SkillId $id): Skill;

    /**
     * @return list<Skill>
     */
    public function allSkills(): array;

    public function saveMemberSkill(MemberSkill $memberSkill): void;

    /**
     * @throws SkillNotFoundException
     */
    public function getMemberSkill(MemberSkillId $id): MemberSkill;

    public function findMemberSkill(AccountId $accountId, SkillId $skillId): ?MemberSkill;

    /**
     * @return list<MemberSkill>
     */
    public function skillsOf(AccountId $accountId): array;

    /**
     * Verified declarations of a skill.
     *
     * @return list<MemberSkill>
     */
    public function verifiedHolders(SkillId $skillId): array;
}
