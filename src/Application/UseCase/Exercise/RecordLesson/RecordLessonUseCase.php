<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\RecordLesson;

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
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\ValueObject\Exercise\LessonId;
use App\Domain\ValueObject\Exercise\LessonKind;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator records a lesson of the after-action review (RETEX) of a finished exercise.
 *
 * @implements UseCaseInterface<RecordLessonRequest, RecordLessonResponse>
 */
final readonly class RecordLessonUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private ExerciseRepositoryInterface $exercises,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param RecordLessonRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ExerciseNotFoundException
     * @throws ExerciseClosedException
     * @throws InvalidValueException
     * @throws ComponentClosedException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): RecordLessonResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $exercise = $this->exerciseAccess->load($actor, $request->exerciseId, HabilitationRole::Coordinator);
        $this->exercises->saveLesson($exercise->learn(
            LessonId::make($this->idGenerator->generate()),
            LessonKind::tryFrom($request->kind) ?? throw new InvalidValueException('Unknown kind of lesson.'),
            new Text($request->content, 5000),
            $actor->id(),
            $this->clock->now(),
        ));

        return new RecordLessonResponse($this->exerciseAccess->present($actor, $exercise));
    }
}
