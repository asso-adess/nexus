<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Structure;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Structure\StructureOutput;

/**
 * @implements ProviderInterface<StructureOutput>
 */
final readonly class GetStructureProvider implements ProviderInterface
{
    public function __construct(
        private GetStructureUseCase $useCase,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): StructureOutput
    {
        return StructureOutput::fromReadModel($this->useCase->execute(new GetStructureRequest($uriVariables['id'] ?? ''))->readModel);
    }
}
