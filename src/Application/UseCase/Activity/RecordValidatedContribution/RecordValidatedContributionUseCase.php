<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\RecordValidatedContribution;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\ActivityLogEntry;
use App\Domain\Exception\Contribution\ContributionNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\ActivityLogRepositoryInterface;
use App\Domain\Port\Repository\ContributionRepositoryInterface;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\ReadModel\Activity\ActivityLogEntryDetails;
use App\Domain\ValueObject\Activity\ActivityLogEntryId;
use App\Domain\ValueObject\Contribution\ContributionId;

/**
 * Reaction to ContributionValidated: writes the contribution in the volunteer's activity log, once.
 *
 * @implements UseCaseInterface<RecordValidatedContributionRequest, RecordValidatedContributionResponse>
 */
final readonly class RecordValidatedContributionUseCase implements UseCaseInterface
{
    public function __construct(
        private ContributionRepositoryInterface $contributions,
        private MissionRepositoryInterface $missions,
        private ActivityLogRepositoryInterface $activityLog,
        private IdGeneratorInterface $idGenerator,
    ) {}

    /**
     * @param RecordValidatedContributionRequest $request
     *
     * @throws ContributionNotFoundException
     * @throws MissionNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): RecordValidatedContributionResponse
    {
        $contribution = $this->contributions->get(ContributionId::make($request->contributionId));
        $entry = ActivityLogEntry::fromValidatedContribution(
            ActivityLogEntryId::make($this->idGenerator->generate()),
            $contribution->accountId(),
            $contribution->id(),
            $this->missions->get($contribution->missionId())->title(),
            $contribution->duration(),
            $contribution->reviewedAt() ?? $contribution->declaredAt(),
        );
        if (!$this->activityLog->hasContribution($contribution->id())) {
            $this->activityLog->save($entry);
        }

        return new RecordValidatedContributionResponse(ActivityLogEntryDetails::of($entry));
    }
}
