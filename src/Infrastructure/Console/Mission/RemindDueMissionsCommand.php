<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Mission;

use App\Application\UseCase\Mission\RemindDueMissions\RemindDueMissionsRequest;
use App\Application\UseCase\Mission\RemindDueMissions\RemindDueMissionsUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Scheduled every morning (MainSchedule): reminds assigned volunteers of the missions due soon.
 */
#[AsCommand(name: 'app:missions:remind-due', description: 'Notify the volunteers assigned to missions due within the next days')]
final readonly class RemindDueMissionsCommand
{
    public function __construct(
        private RemindDueMissionsUseCase $useCase,
    ) {}

    /**
     * @throws \App\Domain\Exception\DomainException
     */
    public function __invoke(SymfonyStyle $io, #[Option(description: 'How many days ahead')] int $days = 2): int
    {
        $io->success(\sprintf('%d reminder(s) sent.', $this->useCase->execute(new RemindDueMissionsRequest($days))->readModel->processed));

        return 0;
    }
}
