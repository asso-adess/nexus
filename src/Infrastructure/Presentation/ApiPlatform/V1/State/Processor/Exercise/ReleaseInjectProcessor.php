<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Exercise\ReleaseInject\ReleaseInjectRequest;
use App\Application\UseCase\Exercise\ReleaseInject\ReleaseInjectUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ExerciseOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<mixed, ExerciseOutput>
 */
final readonly class ReleaseInjectProcessor implements ProcessorInterface
{
    public function __construct(
        private ReleaseInjectUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ExerciseOutput
    {
        return ExerciseOutput::fromReadModel($this->useCase->execute(new ReleaseInjectRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
