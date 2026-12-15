<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Mandate\RevokeDelegation\RevokeDelegationRequest;
use App\Application\UseCase\Mandate\RevokeDelegation\RevokeDelegationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\DelegationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<null, DelegationOutput>
 */
final readonly class RevokeDelegationProcessor implements ProcessorInterface
{
    public function __construct(
        private RevokeDelegationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): DelegationOutput
    {
        return DelegationOutput::fromReadModel($this->useCase->execute(new RevokeDelegationRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
