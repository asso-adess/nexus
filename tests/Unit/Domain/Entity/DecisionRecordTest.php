<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\DecisionRecord;
use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\AccountStatus;
use App\Domain\ValueObject\Decision\DecisionKind;
use App\Domain\ValueObject\Decision\DecisionRecordId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class DecisionRecordTest extends TestCase
{
    public function testAnAccountDecisionKeepsTheStatusItReplaces(): void
    {
        $record = DecisionRecord::accountReviewed(DecisionRecordId::make('d'), AccountId::make('lea'), 'suspend', AccountStatus::Active, AccountStatus::Suspended, AccountId::make('admin'), new \DateTimeImmutable('2026-12-05'));

        self::assertSame(DecisionKind::AccountSuspended, $record->kind());
        self::assertNull($record->structureId(), 'Accounts are reviewed on the platform, not in a structure.');
        self::assertSame(['active', 'suspended', 'admin'], [$record->previousValue()?->value(), $record->newValue()?->value(), $record->decidedBy()->value()]);
        self::assertEquals(new \DateTimeImmutable('2026-12-05'), $record->decidedAt());
    }

    public function testAnUnknownAccountDecisionIsRefused(): void
    {
        $this->expectException(InvalidValueException::class);
        DecisionRecord::accountReviewed(DecisionRecordId::make('d'), AccountId::make('lea'), 'delete', AccountStatus::Active, AccountStatus::Active, AccountId::make('admin'), new \DateTimeImmutable());
    }

    public function testAFirstRoleIsGrantedAndALaterOneChanged(): void
    {
        $granted = DecisionRecord::habilitationGranted(DecisionRecordId::make('d1'), AccountId::make('lea'), StructureId::make('fr'), null, HabilitationRole::Member, AccountId::make('chef'), new \DateTimeImmutable());
        $changed = DecisionRecord::habilitationGranted(DecisionRecordId::make('d2'), AccountId::make('lea'), StructureId::make('fr'), HabilitationRole::Member, HabilitationRole::Coordinator, AccountId::make('chef'), new \DateTimeImmutable());

        self::assertSame([DecisionKind::HabilitationGranted, null, 'member'], [$granted->kind(), $granted->previousValue(), $granted->newValue()?->value()]);
        self::assertSame([DecisionKind::HabilitationChanged, 'member', 'coordinator', 'fr'], [$changed->kind(), $changed->previousValue()?->value(), $changed->newValue()?->value(), $changed->structureId()?->value()]);
    }

    public function testAWithdrawnRoleStaysTraceable(): void
    {
        $record = DecisionRecord::habilitationRevoked(DecisionRecordId::make('d'), AccountId::make('lea'), StructureId::make('fr'), HabilitationRole::Coordinator, AccountId::make('chef'), new \DateTimeImmutable());

        self::assertSame([DecisionKind::HabilitationRevoked, 'coordinator', null, 'lea', 'chef'], [$record->kind(), $record->previousValue()?->value(), $record->newValue(), $record->accountId()->value(), $record->decidedBy()->value()]);
    }

    public function testAMembershipDecisionIsRecordedInItsStructure(): void
    {
        $accepted = DecisionRecord::membershipDecided(DecisionRecordId::make('d1'), AccountId::make('lea'), StructureId::make('fr'), true, AccountId::make('chef'), new \DateTimeImmutable());
        $rejected = DecisionRecord::membershipDecided(DecisionRecordId::make('d2'), AccountId::make('bob'), StructureId::make('fr'), false, AccountId::make('chef'), new \DateTimeImmutable());

        self::assertSame([DecisionKind::MembershipAccepted, DecisionKind::MembershipRejected], [$accepted->kind(), $rejected->kind()]);
        self::assertSame('fr', $accepted->structureId()?->value());
    }
}
