<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\MemberSkill;
use App\Domain\Entity\Skill;
use App\Domain\Exception\Skill\SkillAlreadyExistsException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Skill\MemberSkillId;
use App\Domain\ValueObject\Skill\SkillId;
use App\Domain\ValueObject\Skill\SkillStatus;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineSkillRepository implements SkillRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function saveSkill(Skill $skill): void
    {
        try {
            $this->entityManager->persist($skill);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw SkillAlreadyExistsException::withCode($skill->code()->value());
        }
    }

    public function getSkillByCode(Slug $code): Skill
    {
        return $this->entityManager->getRepository(Skill::class)->findOneBy(['code' => $code]) ?? throw SkillNotFoundException::withCode($code->value());
    }

    public function getSkill(SkillId $id): Skill
    {
        return $this->entityManager->find(Skill::class, $id->value()) ?? throw SkillNotFoundException::withCode($id->value());
    }

    public function allSkills(): array
    {
        return $this->entityManager->getRepository(Skill::class)->findBy([], ['code' => 'ASC']);
    }

    public function saveMemberSkill(MemberSkill $memberSkill): void
    {
        $this->entityManager->persist($memberSkill);
        $this->entityManager->flush();
    }

    public function getMemberSkill(MemberSkillId $id): MemberSkill
    {
        return $this->entityManager->find(MemberSkill::class, $id->value()) ?? throw SkillNotFoundException::memberSkill($id->value());
    }

    public function findMemberSkill(AccountId $accountId, SkillId $skillId): ?MemberSkill
    {
        return $this->entityManager->getRepository(MemberSkill::class)->findOneBy(['accountId' => $accountId, 'skillId' => $skillId]);
    }

    public function skillsOf(AccountId $accountId): array
    {
        return $this->entityManager->getRepository(MemberSkill::class)->findBy(['accountId' => $accountId], ['declaredAt' => 'ASC']);
    }

    public function verifiedHolders(SkillId $skillId): array
    {
        return $this->entityManager->getRepository(MemberSkill::class)->findBy(['skillId' => $skillId, 'status' => SkillStatus::Verified], ['verifiedAt' => 'ASC']);
    }
}
