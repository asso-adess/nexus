<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Domain\Entity\MemberSkill;
use App\Domain\Entity\Skill;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Skill\MemberSkillId;
use App\Domain\ValueObject\Skill\SkillId;
use App\Domain\ValueObject\Skill\SkillLevel;
use Symfony\Component\Uid\Uuid;

/**
 * Fills the skills referential.
 */
final readonly class SkillFactory
{
    public function __construct(
        private SkillRepositoryInterface $skills,
        private AccountRepositoryInterface $accounts,
    ) {}

    public function create(string $code, string $labelFr, ?string $labelEn = null): string
    {
        $id = Uuid::v7()->toRfc4122();
        $this->skills->saveSkill(new Skill(SkillId::make($id), new Slug($code), new Label($labelFr), new Label($labelEn ?? $labelFr), new \DateTimeImmutable()));

        return $id;
    }

    /**
     * Gives a member a skill already verified by a coordinator.
     */
    public function verified(string $email, string $code, string $level = 'intermediate'): string
    {
        $account = $this->accounts->findByEmail(new EmailAddress($email)) ?? throw new \RuntimeException("Unknown account {$email}.");
        $id = Uuid::v7()->toRfc4122();
        $skill = new MemberSkill(MemberSkillId::make($id), $account->id(), $this->skills->getSkillByCode(new Slug($code))->id(), SkillLevel::from($level), new \DateTimeImmutable());
        $skill->verify(AccountId::make(Uuid::v7()->toRfc4122()), new \DateTimeImmutable());
        $this->skills->saveMemberSkill($skill);

        return $id;
    }
}
