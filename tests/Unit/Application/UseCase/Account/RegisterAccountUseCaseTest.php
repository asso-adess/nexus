<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\Account;

use App\Application\UseCase\Account\RegisterAccount\RegisterAccountRequest;
use App\Application\UseCase\Account\RegisterAccount\RegisterAccountUseCase;
use App\Domain\Entity\Account;
use App\Domain\Event\Account\AccountRegistered;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Event\DomainEventPublisherInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Security\PasswordHasherInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\PasswordHash;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use PHPUnit\Framework\TestCase;

final class RegisterAccountUseCaseTest extends TestCase
{
    public function testANewAccountIsPendingAndItsPasswordHashed(): void
    {
        $accounts = $this->createMock(AccountRepositoryInterface::class);
        $accounts->method('findByEmail')->willReturn(null);
        $accounts->expects(self::once())->method('save')->with(self::callback(
            static fn (Account $account): bool => 'hashed' === $account->passwordHash()->value() && !$account->isActive(),
        ));
        $events = $this->createMock(DomainEventPublisherInterface::class);
        $events->expects(self::once())->method('publish')->with(self::isInstanceOf(AccountRegistered::class));

        $account = $this->useCase($accounts, $events)->execute(new RegisterAccountRequest('lea@example.org', 'Léa', 'mot-de-passe-solide', 'en'))->readModel;

        self::assertSame('pending', $account->status);
        self::assertSame('en', $account->preferredLanguage);
    }

    public function testAnEmailAddressIsUsedOnce(): void
    {
        $accounts = $this->createStub(AccountRepositoryInterface::class);
        $accounts->method('findByEmail')->willReturn(Account::register(AccountId::make('1'), new EmailAddress('lea@example.org'), new Label('Léa'), new PasswordHash('x'), new LanguageCode('fr'), new \DateTimeImmutable()));

        $this->expectException(AccountAlreadyExistsException::class);
        $this->useCase($accounts, $this->createStub(DomainEventPublisherInterface::class))->execute(new RegisterAccountRequest('lea@example.org', 'Léa', 'mot-de-passe-solide'));
    }

    public function testAShortPasswordIsRejected(): void
    {
        $this->expectException(InvalidValueException::class);
        $this->useCase($this->createStub(AccountRepositoryInterface::class), $this->createStub(DomainEventPublisherInterface::class))->execute(new RegisterAccountRequest('lea@example.org', 'Léa', 'short'));
    }

    private function useCase(AccountRepositoryInterface $accounts, DomainEventPublisherInterface $events): RegisterAccountUseCase
    {
        $hasher = $this->createStub(PasswordHasherInterface::class);
        $hasher->method('hash')->willReturn(new PasswordHash('hashed'));
        $ids = $this->createStub(IdGeneratorInterface::class);
        $ids->method('generate')->willReturn('id');
        $clock = $this->createStub(ClockInterface::class);
        $clock->method('now')->willReturn(new \DateTimeImmutable('2026-12-01'));

        return new RegisterAccountUseCase($accounts, $hasher, $ids, $clock, $events);
    }
}
