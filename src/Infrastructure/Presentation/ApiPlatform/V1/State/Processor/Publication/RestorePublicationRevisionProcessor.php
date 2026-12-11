<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Publication\RestorePublicationRevision\RestorePublicationRevisionRequest;
use App\Application\UseCase\Publication\RestorePublicationRevision\RestorePublicationRevisionUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<mixed, PublicationOutput>
 */
final readonly class RestorePublicationRevisionProcessor implements ProcessorInterface
{
    public function __construct(
        private RestorePublicationRevisionUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string, number?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): PublicationOutput
    {
        return PublicationOutput::fromManaged($this->useCase->execute(new RestorePublicationRevisionRequest($this->currentUser->id(), $uriVariables['id'] ?? '', (int) ($uriVariables['number'] ?? 0)))->readModel);
    }
}
