<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Publication\MovePublication\MovePublicationRequest;
use App\Application\UseCase\Publication\MovePublication\MovePublicationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\MovePublicationInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<MovePublicationInput, PublicationOutput>
 */
final readonly class MovePublicationProcessor implements ProcessorInterface
{
    public function __construct(
        private MovePublicationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): PublicationOutput
    {
        return PublicationOutput::fromManaged($this->useCase->execute(new MovePublicationRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->transition, $data->publishAt))->readModel);
    }
}
