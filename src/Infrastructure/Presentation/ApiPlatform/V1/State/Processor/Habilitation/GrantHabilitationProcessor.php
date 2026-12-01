<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Habilitation;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Habilitation\GrantHabilitation\GrantHabilitationRequest;
use App\Application\UseCase\Habilitation\GrantHabilitation\GrantHabilitationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Habilitation\GrantHabilitationInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Habilitation\HabilitationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<GrantHabilitationInput, HabilitationOutput>
 */
final readonly class GrantHabilitationProcessor implements ProcessorInterface
{
    public function __construct(
        private GrantHabilitationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): HabilitationOutput
    {
        return HabilitationOutput::fromReadModel($this->useCase->execute(new GrantHabilitationRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->account, $data->role))->readModel);
    }
}
