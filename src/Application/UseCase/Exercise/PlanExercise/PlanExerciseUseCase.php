<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\PlanExercise;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Exercise;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A coordinator plans a simulation exercise for their structure.
 *
 * @implements UseCaseInterface<PlanExerciseRequest, PlanExerciseResponse>
 */
final readonly class PlanExerciseUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private StructureRepositoryInterface $structures,
        private ExerciseRepositoryInterface $exercises,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param PlanExerciseRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws ComponentClosedException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): PlanExerciseResponse
    {
        $this->exerciseAccess->requireOpen();
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Coordinator);

        $exercise = new Exercise(
            ExerciseId::make($this->idGenerator->generate()),
            $structure->id(),
            new Label($request->title),
            new Text($request->scenario, 5000),
            new Day($request->scheduledOn),
            $actor->id(),
            $this->clock->now(),
        );
        $this->exercises->save($exercise);

        return new PlanExerciseResponse($this->exerciseAccess->present($actor, $exercise));
    }
}
