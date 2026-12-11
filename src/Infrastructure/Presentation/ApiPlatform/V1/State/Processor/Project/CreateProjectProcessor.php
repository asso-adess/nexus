<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Project;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Project\CreateProject\CreateProjectRequest;
use App\Application\UseCase\Project\CreateProject\CreateProjectUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project\CreateProjectInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project\ProjectOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<CreateProjectInput, ProjectOutput>
 */
final readonly class CreateProjectProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateProjectUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ProjectOutput
    {
        return ProjectOutput::fromReadModel($this->useCase->execute(new CreateProjectRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->name, $data->description, $data->requiredSkills))->readModel);
    }
}
