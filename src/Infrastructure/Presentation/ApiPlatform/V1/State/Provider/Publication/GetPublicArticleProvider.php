<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Publication\GetPublicArticle\GetPublicArticleRequest;
use App\Application\UseCase\Publication\GetPublicArticle\GetPublicArticleUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicArticleOutput;

/**
 * @implements ProviderInterface<PublicArticleOutput>
 */
final readonly class GetPublicArticleProvider implements ProviderInterface
{
    public function __construct(
        private GetPublicArticleUseCase $useCase,
    ) {}

    /**
     * @param array{code?: string, language?: string, slug?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): PublicArticleOutput
    {
        return PublicArticleOutput::fromReadModel($this->useCase->execute(new GetPublicArticleRequest($uriVariables['code'] ?? '', $uriVariables['language'] ?? '', $uriVariables['slug'] ?? ''))->readModel);
    }
}
