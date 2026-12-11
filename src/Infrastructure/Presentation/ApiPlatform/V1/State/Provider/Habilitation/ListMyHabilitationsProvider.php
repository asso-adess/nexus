<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Habilitation;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Habilitation\ListMyHabilitations\ListMyHabilitationsRequest;
use App\Application\UseCase\Habilitation\ListMyHabilitations\ListMyHabilitationsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Habilitation\HabilitationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<HabilitationOutput>
 */
final readonly class ListMyHabilitationsProvider implements ProviderInterface
{
    public function __construct(
        private ListMyHabilitationsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @return list<HabilitationOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(HabilitationOutput::fromReadModel(...), $this->useCase->execute(new ListMyHabilitationsRequest($this->currentUser->id()))->readModel);
    }
}
