<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\PublishMission;

use App\Application\Service\Project\ProjectAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Mission;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mission\InvalidAssignmentException;
use App\Domain\Exception\Project\ProjectNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ReadModel\Mission\MissionDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator publishes a mission in a project of their structure.
 *
 * @implements UseCaseInterface<PublishMissionRequest, PublishMissionResponse>
 */
final readonly class PublishMissionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ProjectAccess $projectAccess,
        private SkillRepositoryInterface $skills,
        private MissionRepositoryInterface $missions,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param PublishMissionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ProjectNotFoundException
     * @throws SkillNotFoundException
     * @throws InvalidAssignmentException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): PublishMissionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $project = $this->projectAccess->load($actor, $request->projectId, HabilitationRole::Coordinator);
        $now = $this->clock->now();
        $dueOn = new Day($request->dueOn);
        if ($dueOn->isBefore(Day::of($now))) {
            throw InvalidAssignmentException::pastDueDate();
        }
        $requiredSkill = null;
        if (null !== $request->requiredSkill && '' !== $request->requiredSkill) {
            $requiredSkill = $this->skills->getSkillByCode(new Slug($request->requiredSkill))->code();
        }

        $mission = new Mission(MissionId::make($this->idGenerator->generate()), $project->id(), $project->structureId(), new Label($request->title), new Text($request->description, 5000), $dueOn, $requiredSkill, $actor->id(), $now);
        $this->missions->save($mission);

        return new PublishMissionResponse(MissionDetails::of($mission));
    }
}
