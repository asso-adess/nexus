<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Exercise\ScheduleInject\ScheduleInjectRequest;
use App\Application\UseCase\Exercise\ScheduleInject\ScheduleInjectUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ExerciseOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ScheduleInjectInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<ScheduleInjectInput, ExerciseOutput>
 */
final readonly class ScheduleInjectProcessor implements ProcessorInterface
{
    public function __construct(
        private ScheduleInjectUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ExerciseOutput
    {
        return ExerciseOutput::fromReadModel($this->useCase->execute(new ScheduleInjectRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->title, $data->message, $data->offsetMinutes))->readModel);
    }
}
