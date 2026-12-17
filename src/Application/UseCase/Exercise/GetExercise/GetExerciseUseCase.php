<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\GetExercise;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;

/**
 * An exercise with its participants, for the members of its structure.
 *
 * @implements UseCaseInterface<GetExerciseRequest, GetExerciseResponse>
 */
final readonly class GetExerciseUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
    ) {}

    /**
     * @param GetExerciseRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ExerciseNotFoundException
     * @throws ComponentClosedException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetExerciseResponse
    {
        $actor = $this->accessControl->actor($request->actorId);

        return new GetExerciseResponse($this->exerciseAccess->present($actor, $this->exerciseAccess->load($actor, $request->exerciseId)));
    }
}
