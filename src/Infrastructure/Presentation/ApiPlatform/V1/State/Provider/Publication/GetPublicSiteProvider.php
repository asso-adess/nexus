<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteRequest;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicSiteOutput;

/**
 * @implements ProviderInterface<PublicSiteOutput>
 */
final readonly class GetPublicSiteProvider implements ProviderInterface
{
    public function __construct(
        private GetPublicSiteUseCase $useCase,
    ) {}

    /**
     * @param array{code?: string, language?: string}                                 $uriVariables
     * @param array{filters?: array{category?: string, tag?: string, author?: string, q?: string, page?: string}} $context
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): PublicSiteOutput
    {
        $filters = $context['filters'] ?? [];

        return PublicSiteOutput::fromReadModel($this->useCase->execute(new GetPublicSiteRequest($uriVariables['code'] ?? '', $uriVariables['language'] ?? '', $filters['category'] ?? null, $filters['tag'] ?? null, $filters['author'] ?? null, $filters['q'] ?? null, (int) ($filters['page'] ?? 1)))->readModel);
    }
}
