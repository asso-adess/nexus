<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\ListStudies;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\ReadModel\Study\StudyBoard;
use App\Domain\ReadModel\Study\StudySummary;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The studies of a structure, for its members.
 *
 * @implements UseCaseInterface<ListStudiesRequest, ListStudiesResponse>
 */
final readonly class ListStudiesUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private StudyRepositoryInterface $studies,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListStudiesRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListStudiesResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Member);

        return new ListStudiesResponse(new StudyBoard(
            $structure->id()->value(),
            $this->accessControl->has($actor, $structure->id(), HabilitationRole::Coordinator),
            array_map(StudySummary::of(...), $this->studies->ofStructure($structure->id())),
        ));
    }
}
