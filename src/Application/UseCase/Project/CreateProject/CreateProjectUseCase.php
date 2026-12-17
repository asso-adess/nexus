<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\CreateProject;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Project;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\ProjectRepositoryInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Project\ProjectDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Project\ProjectId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A coordinator creates a project in their structure, with the skills it looks for (from the referential).
 *
 * @implements UseCaseInterface<CreateProjectRequest, CreateProjectResponse>
 */
final readonly class CreateProjectUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private SkillRepositoryInterface $skills,
        private ProjectRepositoryInterface $projects,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param CreateProjectRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws SkillNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): CreateProjectResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Coordinator);
        $requiredSkills = new SlugList($request->requiredSkills);
        foreach ($requiredSkills as $code) {
            $this->skills->getSkillByCode($code);
        }

        $project = new Project(ProjectId::make($this->idGenerator->generate()), $structure->id(), new Label($request->name), new Text($request->description, 5000), $requiredSkills, $actor->id(), $this->clock->now());
        $this->projects->save($project);

        return new CreateProjectResponse(ProjectDetails::of($project));
    }
}
