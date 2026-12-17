<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\ApplyToMission;

use App\Application\Service\Mission\MissionAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Participation;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mission\AlreadyParticipatingException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\ReadModel\Mission\ParticipationDetails;
use App\Domain\ValueObject\Mission\ParticipationId;

/**
 * A member of the structure applies to a mission.
 *
 * @implements UseCaseInterface<ApplyToMissionRequest, ApplyToMissionResponse>
 */
final readonly class ApplyToMissionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private MissionAccess $missionAccess,
        private MissionRepositoryInterface $missions,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ApplyToMissionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws MissionNotFoundException
     * @throws AlreadyParticipatingException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): ApplyToMissionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $mission = $this->missionAccess->load($actor, $request->missionId);
        if (null !== $this->missions->findParticipation($mission->id(), $actor->id())) {
            throw AlreadyParticipatingException::create();
        }

        $participation = Participation::apply(ParticipationId::make($this->idGenerator->generate()), $mission->id(), $actor->id(), $this->clock->now());
        $this->missions->saveParticipation($participation);

        return new ApplyToMissionResponse(ParticipationDetails::of($participation));
    }
}
