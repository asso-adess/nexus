<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ScheduleInject;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\ValueObject\Exercise\InjectId;
use App\Domain\ValueObject\Exercise\InjectOffset;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator (the facilitator) schedules an inject of the scenario at T+N minutes.
 *
 * @implements UseCaseInterface<ScheduleInjectRequest, ScheduleInjectResponse>
 */
final readonly class ScheduleInjectUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private ExerciseRepositoryInterface $exercises,
        private IdGeneratorInterface $idGenerator,
    ) {}

    /**
     * @param ScheduleInjectRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ExerciseNotFoundException
     * @throws ExerciseClosedException
     * @throws InvalidValueException
     * @throws ComponentClosedException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ScheduleInjectResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $exercise = $this->exerciseAccess->load($actor, $request->exerciseId, HabilitationRole::Coordinator);
        $this->exercises->saveInject($exercise->scheduleInject(
            InjectId::make($this->idGenerator->generate()),
            new Label($request->title),
            new Text($request->message, 2000),
            new InjectOffset($request->offsetMinutes),
        ));

        return new ScheduleInjectResponse($this->exerciseAccess->present($actor, $exercise));
    }
}
