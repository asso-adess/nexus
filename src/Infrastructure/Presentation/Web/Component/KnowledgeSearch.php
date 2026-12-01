<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Component;

use App\Application\UseCase\Knowledge\SearchArticles\SearchArticlesRequest;
use App\Application\UseCase\Knowledge\SearchArticles\SearchArticlesUseCase;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

/**
 * Knowledge base search, refreshed as the visitor types; only shows what they may read.
 */
#[AsLiveComponent]
final class KnowledgeSearch
{
    use DefaultActionTrait;

    #[LiveProp(writable: true, url: true)]
    public string $q = '';

    public function __construct(
        private readonly SearchArticlesUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    /**
     * @return list<KnowledgeArticleDetails>
     */
    public function getArticles(): array
    {
        return $this->useCase->execute(new SearchArticlesRequest($this->currentUser->idOrNull(), '' === trim($this->q) ? null : $this->q))->readModel;
    }
}
