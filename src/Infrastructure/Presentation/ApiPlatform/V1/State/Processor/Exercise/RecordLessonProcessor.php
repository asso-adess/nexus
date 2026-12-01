<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Exercise\RecordLesson\RecordLessonRequest;
use App\Application\UseCase\Exercise\RecordLesson\RecordLessonUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ExerciseOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\RecordLessonInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<RecordLessonInput, ExerciseOutput>
 */
final readonly class RecordLessonProcessor implements ProcessorInterface
{
    public function __construct(
        private RecordLessonUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ExerciseOutput
    {
        return ExerciseOutput::fromReadModel($this->useCase->execute(new RecordLessonRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->kind, $data->content))->readModel);
    }
}
