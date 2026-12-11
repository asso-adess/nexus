<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ReleaseInject;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\Exercise\InjectNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\ValueObject\Exercise\InjectId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * During the exercise, the facilitator releases an inject to the players; it enters the timeline.
 *
 * @implements UseCaseInterface<ReleaseInjectRequest, ReleaseInjectResponse>
 */
final readonly class ReleaseInjectUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private ExerciseRepositoryInterface $exercises,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ReleaseInjectRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InjectNotFoundException
     * @throws ExerciseNotFoundException
     * @throws ExerciseClosedException
     * @throws ComponentClosedException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ReleaseInjectResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $inject = $this->exercises->getInject(InjectId::make($request->injectId));
        } catch (InvalidValueException) {
            throw InjectNotFoundException::withId($request->injectId);
        }
        $exercise = $this->exerciseAccess->load($actor, $inject->exerciseId()->value(), HabilitationRole::Coordinator);
        $exercise->release($inject, $this->clock->now());
        $this->exercises->saveInject($inject);

        return new ReleaseInjectResponse($this->exerciseAccess->present($actor, $exercise));
    }
}
