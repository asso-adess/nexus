<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Mandate\GrantDelegation\GrantDelegationRequest;
use App\Application\UseCase\Mandate\GrantDelegation\GrantDelegationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\GrantDelegationInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\DelegationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<GrantDelegationInput, DelegationOutput>
 */
final readonly class GrantDelegationProcessor implements ProcessorInterface
{
    public function __construct(
        private GrantDelegationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): DelegationOutput
    {
        return DelegationOutput::fromReadModel($this->useCase->execute(new GrantDelegationRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->delegate, $data->power, $data->object, $data->reference, $data->startsOn, $data->endsOn))->readModel);
    }
}
