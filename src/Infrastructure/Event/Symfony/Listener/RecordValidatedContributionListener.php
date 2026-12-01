<?php

declare(strict_types=1);

namespace App\Infrastructure\Event\Symfony\Listener;

use App\Application\UseCase\Activity\RecordValidatedContribution\RecordValidatedContributionRequest;
use App\Application\UseCase\Activity\RecordValidatedContribution\RecordValidatedContributionUseCase;
use App\Domain\Event\Contribution\ContributionValidated;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Writes a validated contribution in the volunteer's activity log.
 */
#[AsEventListener]
final readonly class RecordValidatedContributionListener
{
    public function __construct(
        private RecordValidatedContributionUseCase $useCase,
    ) {}

    /**
     * @throws \App\Domain\Exception\DomainException
     */
    public function __invoke(ContributionValidated $event): void
    {
        $this->useCase->execute(new RecordValidatedContributionRequest($event->contributionId));
    }
}
