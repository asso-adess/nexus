<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\DeclareContribution;

use App\Application\Service\Mission\MissionAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Contribution;
use App\Domain\Exception\Contribution\InvalidContributionException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\ContributionRepositoryInterface;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\ReadModel\Contribution\ContributionDetails;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Contribution\Duration;
use App\Domain\ValueObject\Shared\Text;

/**
 * A volunteer assigned to a mission declares the time they gave to it.
 *
 * @implements UseCaseInterface<DeclareContributionRequest, DeclareContributionResponse>
 */
final readonly class DeclareContributionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private MissionAccess $missionAccess,
        private MissionRepositoryInterface $missions,
        private ContributionRepositoryInterface $contributions,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param DeclareContributionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws MissionNotFoundException
     * @throws InvalidContributionException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): DeclareContributionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $mission = $this->missionAccess->load($actor, $request->missionId);
        if (true !== $this->missions->findParticipation($mission->id(), $actor->id())?->isAssigned()) {
            throw InvalidContributionException::notAssigned();
        }

        $contribution = new Contribution(ContributionId::make($this->idGenerator->generate()), $mission->id(), $mission->structureId(), $actor->id(), new Duration($request->minutes), new Text($request->description, 2000), $this->clock->now());
        $this->contributions->save($contribution);

        return new DeclareContributionResponse(ContributionDetails::of($contribution, $mission, $actor));
    }
}
