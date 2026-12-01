<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Publication\GetNetworkBlog\GetNetworkBlogRequest;
use App\Application\UseCase\Publication\GetNetworkBlog\GetNetworkBlogUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\NetworkBlogOutput;

/**
 * @implements ProviderInterface<NetworkBlogOutput>
 */
final readonly class GetNetworkBlogProvider implements ProviderInterface
{
    public function __construct(
        private GetNetworkBlogUseCase $useCase,
    ) {}

    /**
     * @param array{filters?: array{country?: string, language?: string}} $context
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): NetworkBlogOutput
    {
        $filters = $context['filters'] ?? [];

        return NetworkBlogOutput::fromReadModel($this->useCase->execute(new GetNetworkBlogRequest($filters['country'] ?? null, $filters['language'] ?? null))->readModel);
    }
}
