<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Brain;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Brain\Assist\AssistRequest;
use App\Application\UseCase\Brain\Assist\AssistUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Brain\AssistanceOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Brain\AssistInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<AssistInput, AssistanceOutput>
 */
final readonly class AssistProcessor implements ProcessorInterface
{
    public function __construct(
        private AssistUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AssistanceOutput
    {
        return AssistanceOutput::fromReadModel($this->useCase->execute(new AssistRequest($this->currentUser->id(), $data->need, $data->language))->readModel);
    }
}
