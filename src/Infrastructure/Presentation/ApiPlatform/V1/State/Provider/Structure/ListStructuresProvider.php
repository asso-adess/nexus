<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Structure;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Structure\ListStructures\ListStructuresRequest;
use App\Application\UseCase\Structure\ListStructures\ListStructuresUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Structure\StructureOutput;

/**
 * @implements ProviderInterface<StructureOutput>
 */
final readonly class ListStructuresProvider implements ProviderInterface
{
    public function __construct(
        private ListStructuresUseCase $useCase,
    ) {}

    /**
     * @return list<StructureOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(StructureOutput::fromReadModel(...), $this->useCase->execute(new ListStructuresRequest())->readModel);
    }
}
