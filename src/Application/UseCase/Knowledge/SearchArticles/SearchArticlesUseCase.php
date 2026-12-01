<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\SearchArticles;

use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Articles matching a full-text query and/or a theme, limited to those the reader may read.
 *
 * @implements UseCaseInterface<SearchArticlesRequest, SearchArticlesResponse>
 */
final readonly class SearchArticlesUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private KnowledgeArticleRepositoryInterface $articles,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param SearchArticlesRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): SearchArticlesResponse
    {
        $reader = $this->accessControl->visitor($request->actorId);
        $structureId = null === $request->structureId || '' === $request->structureId ? null : StructureId::make($request->structureId, $this->idValidator);
        $theme = null === $request->theme || '' === $request->theme ? null : new Slug($request->theme);
        $query = null === $request->query ? null : mb_substr(trim($request->query), 0, 100);

        return new SearchArticlesResponse(array_map(
            static fn (KnowledgeArticle $article): KnowledgeArticleDetails => KnowledgeArticleDetails::of($article),
            $this->knowledgeAccess->readable($reader, $this->articles->search('' === $query ? null : $query, $structureId, $theme)),
        ));
    }
}
