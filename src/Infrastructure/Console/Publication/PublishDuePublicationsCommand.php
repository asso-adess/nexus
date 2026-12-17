<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Publication;

use App\Application\UseCase\Publication\PublishDuePublications\PublishDuePublicationsRequest;
use App\Application\UseCase\Publication\PublishDuePublications\PublishDuePublicationsUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Scheduled every quarter of an hour (MainSchedule): marks the scheduled articles whose date is
 * reached as published.
 */
#[AsCommand(name: 'app:publications:publish-due', description: 'Mark the scheduled blog articles whose date is reached as published')]
final readonly class PublishDuePublicationsCommand
{
    public function __construct(
        private PublishDuePublicationsUseCase $useCase,
    ) {}

    /**
     * @throws \App\Domain\Exception\DomainException
     */
    public function __invoke(SymfonyStyle $io): int
    {
        $io->success(\sprintf('%d article(s) published.', $this->useCase->execute(new PublishDuePublicationsRequest())->readModel->processed));

        return 0;
    }
}
