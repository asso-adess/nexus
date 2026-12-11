<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\RegisterToExercise;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\Exercise\AlreadyRegisteredException;
use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\ValueObject\Exercise\ExerciseParticipantId;

/**
 * A member of the structure registers to one of its exercises, until it is finished.
 *
 * @implements UseCaseInterface<RegisterToExerciseRequest, RegisterToExerciseResponse>
 */
final readonly class RegisterToExerciseUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private ExerciseRepositoryInterface $exercises,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param RegisterToExerciseRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ExerciseNotFoundException
     * @throws ExerciseClosedException
     * @throws AlreadyRegisteredException
     * @throws AccountNotFoundException
     * @throws ComponentClosedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): RegisterToExerciseResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $exercise = $this->exerciseAccess->load($actor, $request->exerciseId);
        $this->exercises->saveParticipant($exercise->register(ExerciseParticipantId::make($this->idGenerator->generate()), $actor->id(), $this->clock->now()));

        return new RegisterToExerciseResponse($this->exerciseAccess->present($actor, $exercise));
    }
}
