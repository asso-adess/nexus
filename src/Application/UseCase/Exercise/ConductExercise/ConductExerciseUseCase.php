<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ConductExercise;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * A coordinator starts then finishes an exercise (planned → running → finished).
 *
 * @implements UseCaseInterface<ConductExerciseRequest, ConductExerciseResponse>
 */
final readonly class ConductExerciseUseCase implements UseCaseInterface
{
    private const array TRANSITIONS = ['start', 'finish'];

    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private ExerciseRepositoryInterface $exercises,
        private WorkflowEngineInterface $workflow,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ConductExerciseRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ExerciseNotFoundException
     * @throws TransitionNotAllowedException
     * @throws InvalidValueException
     * @throws ComponentClosedException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ConductExerciseResponse
    {
        if (!\in_array($request->transition, self::TRANSITIONS, true)) {
            throw new InvalidValueException('Unknown conduct step.');
        }
        $actor = $this->accessControl->actor($request->actorId);
        $exercise = $this->exerciseAccess->load($actor, $request->exerciseId, HabilitationRole::Coordinator);
        $this->workflow->apply(ExerciseAccess::WORKFLOW, $exercise, $request->transition);
        $exercise->recordConduct($this->clock->now());
        $this->exercises->save($exercise);

        return new ConductExerciseResponse($this->exerciseAccess->present($actor, $exercise));
    }
}
