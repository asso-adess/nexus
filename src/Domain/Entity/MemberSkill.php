<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Skill\InvalidSkillVerificationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Skill\MemberSkillId;
use App\Domain\ValueObject\Skill\SkillId;
use App\Domain\ValueObject\Skill\SkillLevel;
use App\Domain\ValueObject\Skill\SkillStatus;

/**
 * A skill declared by a member, verified by a coordinator before it is relied on
 * to mobilise the member.
 */
final class MemberSkill
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private SkillStatus $status = SkillStatus::Declared;
    private ?AccountId $verifiedBy = null;
    private ?\DateTimeImmutable $verifiedAt = null;

    public function __construct(
        private MemberSkillId $id,
        private AccountId $accountId,
        private SkillId $skillId,
        private SkillLevel $level,
        private \DateTimeImmutable $declaredAt,
    ) {}

    /**
     * A new declaration (another level) has to be verified again.
     */
    public function redeclare(SkillLevel $level, \DateTimeImmutable $now): void
    {
        $this->level = $level;
        $this->declaredAt = $now;
        $this->status = SkillStatus::Declared;
        $this->verifiedBy = null;
        $this->verifiedAt = null;
    }

    /**
     * @throws InvalidSkillVerificationException
     */
    public function verify(AccountId $verifier, \DateTimeImmutable $now): void
    {
        if ($verifier->equals($this->accountId)) {
            throw InvalidSkillVerificationException::ownSkill();
        }
        if (SkillStatus::Verified === $this->status) {
            throw InvalidSkillVerificationException::alreadyVerified();
        }
        $this->status = SkillStatus::Verified;
        $this->verifiedBy = $verifier;
        $this->verifiedAt = $now;
    }

    public function isVerified(): bool
    {
        return SkillStatus::Verified === $this->status;
    }

    public function id(): MemberSkillId
    {
        return $this->id;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function skillId(): SkillId
    {
        return $this->skillId;
    }

    public function level(): SkillLevel
    {
        return $this->level;
    }

    public function status(): SkillStatus
    {
        return $this->status;
    }

    public function verifiedBy(): ?AccountId
    {
        return $this->verifiedBy;
    }

    public function verifiedAt(): ?\DateTimeImmutable
    {
        return $this->verifiedAt;
    }

    public function declaredAt(): \DateTimeImmutable
    {
        return $this->declaredAt;
    }
}
