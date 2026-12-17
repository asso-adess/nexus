<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Account;

use App\Application\UseCase\Account\CreatePlatformAdmin\CreatePlatformAdminRequest;
use App\Application\UseCase\Account\CreatePlatformAdmin\CreatePlatformAdminUseCase;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:account:create-admin', description: 'Create an active platform administrator (ADESS International)')]
final readonly class CreatePlatformAdminCommand
{
    public function __construct(
        private CreatePlatformAdminUseCase $useCase,
    ) {}

    /**
     * @throws AccountAlreadyExistsException
     * @throws InvalidValueException
     */
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Email address')] string $email,
        #[Argument('Display name')] string $name,
        #[Argument('Password (12 characters at least)')] string $password,
    ): int {
        $account = $this->useCase->execute(new CreatePlatformAdminRequest($email, $name, $password))->readModel;
        $io->success(\sprintf('Platform administrator %s created.', $account->id));

        return 0;
    }
}
