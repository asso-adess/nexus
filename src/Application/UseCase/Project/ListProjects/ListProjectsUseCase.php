<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\ListProjects;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\ProjectRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Project\ProjectBoard;
use App\Domain\ReadModel\Project\ProjectDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The projects of a structure, for its members.
 *
 * @implements UseCaseInterface<ListProjectsRequest, ListProjectsResponse>
 */
final readonly class ListProjectsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private ProjectRepositoryInterface $projects,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListProjectsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListProjectsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Member);

        return new ListProjectsResponse(new ProjectBoard(
            $structure->id()->value(),
            $this->accessControl->has($actor, $structure->id(), HabilitationRole::Coordinator),
            array_map(ProjectDetails::of(...), $this->projects->ofStructure($structure->id())),
        ));
    }
}
