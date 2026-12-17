<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\CreatePlatformAdmin;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Account;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Clock\ClockInterface;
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
 * Creates an active platform administrator (bootstrap, from the command line only).
 *
 * @implements UseCaseInterface<CreatePlatformAdminRequest, CreatePlatformAdminResponse>
 */
final readonly class CreatePlatformAdminUseCase implements UseCaseInterface
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private PasswordHasherInterface $passwordHasher,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param CreatePlatformAdminRequest $request
     *
     * @throws InvalidValueException
     * @throws AccountAlreadyExistsException
     */
    public function execute(UseCaseRequestInterface $request): CreatePlatformAdminResponse
    {
        $email = new EmailAddress($request->email);
        if (null !== $this->accounts->findByEmail($email)) {
            throw AccountAlreadyExistsException::withEmail();
        }
        $account = Account::platformAdministrator(
            AccountId::make($this->idGenerator->generate()),
            $email,
            new Label($request->displayName, 100),
            $this->passwordHasher->hash(new PlainPassword($request->password)),
            new LanguageCode($request->preferredLanguage),
            $this->clock->now(),
        );
        $this->accounts->save($account);

        return new CreatePlatformAdminResponse(AccountDetails::fromAccount($account));
    }
}
