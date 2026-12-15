<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Delegation;
use App\Domain\Entity\Mandate;
use App\Domain\Exception\Mandate\InvalidMandateException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mandate\DelegationId;
use App\Domain\ValueObject\Mandate\MandateBasis;
use App\Domain\ValueObject\Mandate\MandateFunction;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Mandate\Power;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Structure\StructureType;
use PHPUnit\Framework\TestCase;

final class MandateTest extends TestCase
{
    private const string NOW = '2026-12-15 10:00';

    public function testAPresidentInTheirTermHoldsThePowersOfTheStructure(): void
    {
        $mandate = self::mandate(MandateFunction::President);
        $now = new \DateTimeImmutable(self::NOW);

        self::assertTrue($mandate->isInForceAt($now));
        self::assertSame('in_force', $mandate->statusAt($now));
        foreach (Power::cases() as $power) {
            self::assertTrue($mandate->confers($power, $now), $power->value);
        }
    }

    public function testTheTermBoundsTheMandate(): void
    {
        $mandate = self::mandate(MandateFunction::President, starts: '2026-12-15', ends: '2026-12-31');

        self::assertSame('upcoming', $mandate->statusAt(new \DateTimeImmutable('2026-12-14 23:00')));
        self::assertFalse($mandate->confers(Power::ApproveExceptionalAccess, new \DateTimeImmutable('2026-12-14 23:00')));
        self::assertTrue($mandate->isInForceAt(new \DateTimeImmutable('2026-12-15 00:00')));
        self::assertTrue($mandate->isInForceAt(new \DateTimeImmutable('2026-12-31 23:59')), 'The last day is included.');
        self::assertSame('expired', $mandate->statusAt(new \DateTimeImmutable('2027-01-01 00:00')));
        self::assertFalse($mandate->confers(Power::ApproveExceptionalAccess, new \DateTimeImmutable('2027-01-01 00:00')));
    }

    public function testNoOtherFunctionHoldsAPowerByItself(): void
    {
        $now = new \DateTimeImmutable(self::NOW);
        foreach (MandateFunction::cases() as $function) {
            if (MandateFunction::President === $function) {
                continue;
            }
            self::assertFalse(self::mandate($function)->confers(Power::ApproveExceptionalAccess, $now), $function->value);
        }
    }

    public function testAMandatePreparedOnThe2027TextsGivesNothing(): void
    {
        $mandate = self::mandate(MandateFunction::President, MandateBasis::Target2027);
        $now = new \DateTimeImmutable(self::NOW);

        self::assertSame('prepared', $mandate->statusAt($now));
        self::assertFalse($mandate->confers(Power::ApproveExceptionalAccess, $now));
    }

    public function testAnEndedMandateGivesNothingAndKeepsTheDecision(): void
    {
        $mandate = self::mandate(MandateFunction::President);
        $now = new \DateTimeImmutable(self::NOW);

        $mandate->end(AccountId::make('marc'), new Label('PV du CA du 14/12/2026 (fictif)'), $now);

        self::assertSame('ended', $mandate->statusAt($now));
        self::assertFalse($mandate->confers(Power::ApproveExceptionalAccess, $now));
        self::assertSame('PV du CA du 14/12/2026 (fictif)', $mandate->endReference()?->value());
        $this->expectException(InvalidMandateException::class);
        $mandate->end(AccountId::make('marc'), new Label('Encore'), $now);
    }

    public function testATermCannotEndBeforeItStarts(): void
    {
        $this->expectException(InvalidMandateException::class);
        self::mandate(MandateFunction::Treasurer, starts: '2026-06-01', ends: '2026-05-31');
    }

    public function testFunctionsBelongToATypeOfStructure(): void
    {
        self::assertTrue(MandateFunction::BoardMember->existsIn(StructureType::National));
        self::assertFalse(MandateFunction::BoardMember->existsIn(StructureType::International));
        self::assertTrue(MandateFunction::GuaranteeCouncilMember->existsIn(StructureType::International));
        self::assertFalse(MandateFunction::GuaranteeCouncilMember->existsIn(StructureType::National));
        self::assertTrue(MandateFunction::President->existsIn(StructureType::International));
        self::assertFalse(MandateFunction::ProjectLead->isStatutory());
        self::assertTrue(MandateFunction::EthicsCommitteeMember->isStatutory());
    }

    public function testThePresidentDelegatesOnePowerForALimitedTime(): void
    {
        $now = new \DateTimeImmutable(self::NOW);
        $delegation = self::delegation(self::mandate(MandateFunction::President), 'chloe', '2026-12-15', '2027-01-15');

        self::assertTrue($delegation->isInForceAt($now));
        self::assertFalse($delegation->isInForceAt(new \DateTimeImmutable('2027-01-16 00:00')));
        self::assertSame('expired', $delegation->statusAt(new \DateTimeImmutable('2027-01-16 00:00')));

        $delegation->revoke(AccountId::make('paule'), $now);
        self::assertFalse($delegation->isInForceAt($now));
        self::assertSame('revoked', $delegation->statusAt($now));
        $this->expectException(InvalidMandateException::class);
        $delegation->revoke(AccountId::make('paule'), $now);
    }

    public function testOnlyAMandateThatHoldsThePowerDelegatesIt(): void
    {
        $this->expectException(InvalidMandateException::class);
        self::delegation(self::mandate(MandateFunction::Treasurer), 'chloe', '2026-12-15', '2027-01-15');
    }

    public function testNobodyDelegatesToThemselves(): void
    {
        $this->expectException(ActionNotAllowedException::class);
        self::delegation(self::mandate(MandateFunction::President), 'paule', '2026-12-15', '2027-01-15');
    }

    public function testADelegationDoesNotOutliveTheMandate(): void
    {
        $this->expectException(InvalidMandateException::class);
        self::delegation(self::mandate(MandateFunction::President, ends: '2027-01-01'), 'chloe', '2026-12-15', '2027-01-15');
    }

    public function testADelegationAlreadyOverIsRefused(): void
    {
        $this->expectException(InvalidMandateException::class);
        self::delegation(self::mandate(MandateFunction::President), 'chloe', '2026-11-01', '2026-12-01');
    }

    private static function mandate(MandateFunction $function, MandateBasis $basis = MandateBasis::ActsInForce, string $starts = '2026-01-01', ?string $ends = '2027-12-31'): Mandate
    {
        return Mandate::record(MandateId::make('m1'), AccountId::make('paule'), StructureId::make('fr'), $function, $basis, new Label('PV fictif'), new Day($starts), null === $ends ? null : new Day($ends), true, AccountId::make('marc'), new \DateTimeImmutable('2026-01-01'));
    }

    private static function delegation(Mandate $mandate, string $delegate, string $starts, string $ends): Delegation
    {
        return Delegation::grant(DelegationId::make('d1'), $mandate, AccountId::make($delegate), Power::ApproveExceptionalAccess, new Label('Accès exceptionnels'), new Label('Délégation fictive'), new Day($starts), new Day($ends), new \DateTimeImmutable(self::NOW));
    }
}
