<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Knowledge;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Knowledge\GetArticle\GetArticleRequest;
use App\Application\UseCase\Knowledge\GetArticle\GetArticleUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<KnowledgeArticleOutput>
 */
final readonly class GetArticleProvider implements ProviderInterface
{
    public function __construct(
        private GetArticleUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): KnowledgeArticleOutput
    {
        return KnowledgeArticleOutput::fromReadModel($this->useCase->execute(new GetArticleRequest($this->currentUser->idOrNull(), $uriVariables['id'] ?? ''))->readModel);
    }
}
