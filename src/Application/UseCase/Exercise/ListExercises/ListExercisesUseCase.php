<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ListExercises;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Exercise;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Exercise\ExerciseBoard;
use App\Domain\ReadModel\Exercise\ExerciseSummary;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The exercises of a structure, for its members.
 *
 * @implements UseCaseInterface<ListExercisesRequest, ListExercisesResponse>
 */
final readonly class ListExercisesUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private StructureRepositoryInterface $structures,
        private ExerciseRepositoryInterface $exercises,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListExercisesRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws ComponentClosedException
     */
    public function execute(UseCaseRequestInterface $request): ListExercisesResponse
    {
        $this->exerciseAccess->requireOpen();
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Member);

        return new ListExercisesResponse(new ExerciseBoard(
            $structure->id()->value(),
            $this->accessControl->has($actor, $structure->id(), HabilitationRole::Coordinator),
            array_map(fn (Exercise $exercise): ExerciseSummary => ExerciseSummary::of($exercise, \count($this->exercises->participantsOf($exercise->id()))), $this->exercises->ofStructure($structure->id())),
        ));
    }
}
