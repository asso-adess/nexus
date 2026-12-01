<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\ReviewContribution;

use App\Application\Service\Contribution\ContributionPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Event\Contribution\ContributionValidated;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Contribution\ContributionNotFoundException;
use App\Domain\Exception\Contribution\InvalidContributionException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Event\DomainEventPublisherInterface;
use App\Domain\Port\Repository\ContributionRepositoryInterface;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * A coordinator of the structure validates or rejects a contribution (never their own).
 *
 * @implements UseCaseInterface<ReviewContributionRequest, ReviewContributionResponse>
 */
final readonly class ReviewContributionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ContributionRepositoryInterface $contributions,
        private ContributionPresenter $presenter,
        private ClockInterface $clock,
        private DomainEventPublisherInterface $events,
    ) {}

    /**
     * @param ReviewContributionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ContributionNotFoundException
     * @throws InvalidContributionException
     * @throws InvalidValueException
     * @throws MissionNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ReviewContributionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $contribution = $this->contributions->get(ContributionId::make($request->contributionId));
        } catch (InvalidValueException) {
            throw ContributionNotFoundException::withId($request->contributionId);
        }
        $this->accessControl->require($actor, $contribution->structureId(), HabilitationRole::Coordinator);
        $now = $this->clock->now();

        match ($request->decision) {
            'validate' => $contribution->validate($actor->id(), $now),
            'reject' => $contribution->reject($actor->id(), $now),
            default => throw new InvalidValueException('The decision must be "validate" or "reject".'),
        };
        $this->contributions->save($contribution);
        if ('validate' === $request->decision) {
            $this->events->publish(new ContributionValidated($contribution->id()->value(), $contribution->accountId()->value(), $contribution->missionId()->value(), $contribution->structureId()->value(), $contribution->duration()->minutes(), $now));
        }

        return new ReviewContributionResponse($this->presenter->present($contribution));
    }
}
