<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Service;

use App\Application\Service\Security\CompetentAuthority;
use App\Domain\Entity\Account;
use App\Domain\Entity\Delegation;
use App\Domain\Entity\Mandate;
use App\Domain\Exception\Mandate\MandateNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\AccountStatus;
use App\Domain\ValueObject\Account\PasswordHash;
use App\Domain\ValueObject\Mandate\DelegationId;
use App\Domain\ValueObject\Mandate\MandateBasis;
use App\Domain\ValueObject\Mandate\MandateFunction;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Mandate\Power;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class CompetentAuthorityTest extends TestCase
{
    private const string NOW = '2026-12-15 10:00';

    /** @var list<Mandate> */
    private array $mandates = [];
    /** @var list<Delegation> */
    private array $delegations = [];
    /** @var list<string> */
    private array $suspended = [];

    public function testThePresidentHoldsThePowerInTheirStructureOnly(): void
    {
        $this->mandates[] = self::mandate('m1', 'paule', MandateFunction::President);
        $authority = $this->authority();

        self::assertSame('mandate:president', $authority->titleOf(self::account('paule'), StructureId::make('fr'), Power::ApproveExceptionalAccess));
        self::assertFalse($authority->holds(self::account('paule'), StructureId::make('be'), Power::ApproveExceptionalAccess));
        self::assertTrue($authority->existsFor(StructureId::make('fr'), Power::ApproveExceptionalAccess));
        self::assertFalse($authority->existsFor(StructureId::make('be'), Power::ApproveExceptionalAccess));
        self::assertTrue($authority->holdsAnyPower(self::account('paule')));
    }

    public function testATechnicalRoleHoldsNoPower(): void
    {
        $authority = $this->authority();
        $admin = Account::platformAdministrator(AccountId::make('ada'), new EmailAddress('ada@adess.test'), new Label('Ada'), new PasswordHash('h'), new LanguageCode('fr'), new \DateTimeImmutable(self::NOW));

        self::assertFalse($authority->holds($admin, StructureId::make('fr'), Power::ApproveExceptionalAccess));
        self::assertFalse($authority->holdsAnyPower($admin));
        $this->expectException(ActionNotAllowedException::class);
        $authority->require($admin, StructureId::make('fr'), Power::ApproveExceptionalAccess);
    }

    public function testADelegateHoldsTheDelegatedPowerOnly(): void
    {
        $this->mandates[] = $mandate = self::mandate('m1', 'paule', MandateFunction::President);
        $this->delegations[] = self::delegation('d1', $mandate, 'chloe', Power::ApproveExceptionalAccess);
        $authority = $this->authority();

        self::assertSame('delegation:d1', $authority->titleOf(self::account('chloe'), StructureId::make('fr'), Power::ApproveExceptionalAccess));
        self::assertFalse($authority->holds(self::account('chloe'), StructureId::make('fr'), Power::AuthoriseAi));
        self::assertNull($authority->mandateGiving(self::account('chloe'), StructureId::make('fr'), Power::ApproveExceptionalAccess), 'A delegate cannot delegate in turn.');
        self::assertEquals([StructureId::make('fr')], $authority->structuresOf(self::account('chloe'), Power::ApproveExceptionalAccess));
    }

    public function testADelegationLapsesWithTheMandateItComesFrom(): void
    {
        $this->mandates[] = $mandate = self::mandate('m1', 'paule', MandateFunction::President);
        $this->delegations[] = self::delegation('d1', $mandate, 'chloe', Power::ApproveExceptionalAccess);
        $mandate->end(AccountId::make('marc'), new Label('Décision fictive'), new \DateTimeImmutable(self::NOW));
        $authority = $this->authority();

        self::assertFalse($authority->holds(self::account('chloe'), StructureId::make('fr'), Power::ApproveExceptionalAccess));
        self::assertFalse($authority->existsFor(StructureId::make('fr'), Power::ApproveExceptionalAccess));
    }

    public function testASuspendedHolderKeepsTheMandateButTheStructureHasNoAuthorityAbleToAct(): void
    {
        $this->mandates[] = $mandate = self::mandate('m1', 'paule', MandateFunction::President);
        $this->suspended[] = 'paule';
        $authority = $this->authority();

        self::assertTrue($mandate->isInForceAt(new \DateTimeImmutable(self::NOW)));
        self::assertFalse($authority->existsFor(StructureId::make('fr'), Power::ApproveExceptionalAccess));
    }

    private function authority(): CompetentAuthority
    {
        $repository = new class($this->mandates, $this->delegations) implements MandateRepositoryInterface {
            /**
             * @param list<Mandate>    $mandates
             * @param list<Delegation> $delegations
             */
            public function __construct(private array $mandates, private array $delegations) {}

            public function save(Mandate $mandate): void {}

            public function get(MandateId $id): Mandate
            {
                foreach ($this->mandates as $mandate) {
                    if ($mandate->id()->equals($id)) {
                        return $mandate;
                    }
                }
                throw MandateNotFoundException::withId($id->value());
            }

            public function ofStructure(StructureId $structureId): array
            {
                return array_values(array_filter($this->mandates, static fn (Mandate $mandate): bool => $mandate->structureId()->equals($structureId)));
            }

            public function ofAccount(AccountId $accountId): array
            {
                return array_values(array_filter($this->mandates, static fn (Mandate $mandate): bool => $mandate->accountId()->equals($accountId)));
            }

            public function saveDelegation(Delegation $delegation): void {}

            public function getDelegation(DelegationId $id): never
            {
                throw new \LogicException('Not used.');
            }

            public function delegationsOfStructure(StructureId $structureId): array
            {
                return array_values(array_filter($this->delegations, static fn (Delegation $delegation): bool => $delegation->structureId()->equals($structureId)));
            }

            public function delegationsTo(AccountId $delegateId): array
            {
                return array_values(array_filter($this->delegations, static fn (Delegation $delegation): bool => $delegation->delegateId()->equals($delegateId)));
            }
        };
        $accounts = $this->createStub(AccountRepositoryInterface::class);
        $accounts->method('get')->willReturnCallback(fn (AccountId $id): Account => self::account($id->value(), !\in_array($id->value(), $this->suspended, true)));
        $clock = $this->createStub(ClockInterface::class);
        $clock->method('now')->willReturn(new \DateTimeImmutable(self::NOW));

        return new CompetentAuthority($repository, $accounts, $clock);
    }

    private static function account(string $id, bool $active = true): Account
    {
        $account = Account::register(AccountId::make($id), new EmailAddress($id.'@adess.test'), new Label(ucfirst($id)), new PasswordHash('h'), new LanguageCode('fr'), new \DateTimeImmutable(self::NOW));
        $account->setStatus($active ? AccountStatus::Active : AccountStatus::Suspended);

        return $account;
    }

    private static function mandate(string $id, string $holder, MandateFunction $function): Mandate
    {
        return Mandate::record(MandateId::make($id), AccountId::make($holder), StructureId::make('fr'), $function, MandateBasis::ActsInForce, new Label('PV fictif'), new Day('2026-01-01'), new Day('2027-12-31'), true, AccountId::make('marc'), new \DateTimeImmutable('2026-01-01'));
    }

    private static function delegation(string $id, Mandate $mandate, string $delegate, Power $power): Delegation
    {
        return Delegation::grant(DelegationId::make($id), $mandate, AccountId::make($delegate), $power, new Label('Objet fictif'), new Label('Délégation fictive'), new Day('2026-12-01'), new Day('2027-01-31'), new \DateTimeImmutable(self::NOW));
    }
}
