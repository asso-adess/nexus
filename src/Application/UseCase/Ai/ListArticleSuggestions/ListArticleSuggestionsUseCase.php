<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\ListArticleSuggestions;

use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AiSuggestionRepositoryInterface;
use App\Domain\ReadModel\Ai\SuggestionDetails;

/**
 * The AI suggestions of an article, for those who edit it.
 *
 * @implements UseCaseInterface<ListArticleSuggestionsRequest, ListArticleSuggestionsResponse>
 */
final readonly class ListArticleSuggestionsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private AiSuggestionRepositoryInterface $suggestions,
    ) {}

    /**
     * @param ListArticleSuggestionsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws KnowledgeArticleNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListArticleSuggestionsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $article = $this->knowledgeAccess->load($actor, $request->articleId);
        if (!$this->knowledgeAccess->canEdit($actor, $article)) {
            throw ActionNotAllowedException::missingRole('coordinator');
        }

        return new ListArticleSuggestionsResponse(array_map(SuggestionDetails::of(...), $this->suggestions->ofArticle($article->id())));
    }
}
