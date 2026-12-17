<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Knowledge;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Knowledge\SearchArticles\SearchArticlesRequest;
use App\Application\UseCase\Knowledge\SearchArticles\SearchArticlesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\QueryParameters;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<KnowledgeArticleOutput>
 */
final readonly class SearchArticlesProvider implements ProviderInterface
{
    public function __construct(
        private SearchArticlesUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @return list<KnowledgeArticleOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $query = QueryParameters::fromContext($context);

        return array_map(KnowledgeArticleOutput::fromReadModel(...), $this->useCase->execute(new SearchArticlesRequest($this->currentUser->idOrNull(), $query->string('q'), $query->string('structureId'), $query->string('theme')))->readModel);
    }
}
