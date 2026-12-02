<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Notification;

use App\Application\UseCase\Preference\SendDigests\SendDigestsRequest;
use App\Application\UseCase\Preference\SendDigests\SendDigestsUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Scheduled every hour (MainSchedule): each member gets their digest when it is due.
 */
#[AsCommand(name: 'app:notifications:send-digests', description: 'Email the digest of unread notifications to the members it is due to')]
final readonly class SendDigestsCommand
{
    public function __construct(
        private SendDigestsUseCase $useCase,
    ) {}

    public function __invoke(SymfonyStyle $io): int
    {
        $io->success(\sprintf('%d digest(s) sent.', $this->useCase->execute(new SendDigestsRequest())->readModel->processed));

        return 0;
    }
}
