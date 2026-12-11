<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Ai;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Ai\GetAiUsage\GetAiUsageRequest;
use App\Application\UseCase\Ai\GetAiUsage\GetAiUsageUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai\AiUsageOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<AiUsageOutput>
 */
final readonly class GetAiUsageProvider implements ProviderInterface
{
    public function __construct(
        private GetAiUsageUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): AiUsageOutput
    {
        return AiUsageOutput::fromReadModel($this->useCase->execute(new GetAiUsageRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel);
    }
}
