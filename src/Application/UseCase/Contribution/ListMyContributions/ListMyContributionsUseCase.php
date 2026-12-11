<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\ListMyContributions;

use App\Application\Service\Contribution\ContributionPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Contribution;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\ContributionRepositoryInterface;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\ReadModel\Contribution\MyContributions;
use App\Domain\ReadModel\Mission\MissionDetails;
use App\Domain\ValueObject\Contribution\ContributionStatus;

/**
 * @implements UseCaseInterface<ListMyContributionsRequest, ListMyContributionsResponse>
 */
final readonly class ListMyContributionsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ContributionRepositoryInterface $contributions,
        private MissionRepositoryInterface $missions,
        private ContributionPresenter $presenter,
    ) {}

    /**
     * @param ListMyContributionsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws MissionNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListMyContributionsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $contributions = $this->contributions->ofAccount($actor->id());

        return new ListMyContributionsResponse(new MyContributions(
            array_map($this->presenter->present(...), $contributions),
            array_map(static fn ($mission): MissionDetails => MissionDetails::of($mission), $this->missions->assignedTo($actor->id())),
            array_sum(array_map(
                static fn (Contribution $contribution): int => ContributionStatus::Validated === $contribution->status() ? $contribution->duration()->minutes() : 0,
                $contributions,
            )),
        ));
    }
}
