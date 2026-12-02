<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\RegisterAccount;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Account;
use App\Domain\Event\Account\AccountRegistered;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Event\DomainEventPublisherInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Security\PasswordHasherInterface;
use App\Domain\ReadModel\Account\AccountDetails;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\PlainPassword;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;

/**
 * Self-registration: the account is created pending, it waits for a human validation.
 *
 * @implements UseCaseInterface<RegisterAccountRequest, RegisterAccountResponse>
 */
final readonly class RegisterAccountUseCase implements UseCaseInterface
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private PasswordHasherInterface $passwordHasher,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
        private DomainEventPublisherInterface $events,
    ) {}

    /**
     * @param RegisterAccountRequest $request
     *
     * @throws InvalidValueException
     * @throws AccountAlreadyExistsException
     */
    public function execute(UseCaseRequestInterface $request): RegisterAccountResponse
    {
        $email = new EmailAddress($request->email);
        $displayName = new Label($request->displayName, 100);
        $password = new PlainPassword($request->password);
        $language = new LanguageCode($request->preferredLanguage);
        if (null !== $this->accounts->findByEmail($email)) {
            throw AccountAlreadyExistsException::withEmail();
        }

        $account = Account::register(AccountId::make($this->idGenerator->generate()), $email, $displayName, $this->passwordHasher->hash($password), $language, $this->clock->now());
        $this->accounts->save($account);
        $this->events->publish(new AccountRegistered($account->id()->value(), $account->createdAt()));

        return new RegisterAccountResponse(AccountDetails::fromAccount($account));
    }
}
