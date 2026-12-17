<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\MemberSkill;
use App\Domain\Exception\Skill\InvalidSkillVerificationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Skill\MemberSkillId;
use App\Domain\ValueObject\Skill\SkillId;
use App\Domain\ValueObject\Skill\SkillLevel;
use PHPUnit\Framework\TestCase;

final class MemberSkillTest extends TestCase
{
    public function testACoordinatorVerifiesAndARedeclarationResetsIt(): void
    {
        $skill = new MemberSkill(MemberSkillId::make('1'), AccountId::make('lea'), SkillId::make('s'), SkillLevel::Beginner, new \DateTimeImmutable());
        $skill->verify(AccountId::make('coordinator'), new \DateTimeImmutable());
        self::assertTrue($skill->isVerified());

        $skill->redeclare(SkillLevel::Expert, new \DateTimeImmutable());
        self::assertFalse($skill->isVerified());
        self::assertNull($skill->verifiedBy());
        self::assertSame(SkillLevel::Expert, $skill->level());
    }

    public function testNobodyVerifiesTheirOwnSkill(): void
    {
        $skill = new MemberSkill(MemberSkillId::make('1'), AccountId::make('lea'), SkillId::make('s'), SkillLevel::Beginner, new \DateTimeImmutable());

        $this->expectException(InvalidSkillVerificationException::class);
        $skill->verify(AccountId::make('lea'), new \DateTimeImmutable());
    }

    public function testASkillIsVerifiedOnce(): void
    {
        $skill = new MemberSkill(MemberSkillId::make('1'), AccountId::make('lea'), SkillId::make('s'), SkillLevel::Beginner, new \DateTimeImmutable());
        $skill->verify(AccountId::make('coordinator'), new \DateTimeImmutable());

        $this->expectException(InvalidSkillVerificationException::class);
        $skill->verify(AccountId::make('other'), new \DateTimeImmutable());
    }
}
