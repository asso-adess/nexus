<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\GetArticle;

use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

/**
 * An article the reader (possibly anonymous) may read; otherwise "not found".
 *
 * @implements UseCaseInterface<GetArticleRequest, GetArticleResponse>
 */
final readonly class GetArticleUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
    ) {}

    /**
     * @param GetArticleRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws KnowledgeArticleNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetArticleResponse
    {
        $reader = $this->accessControl->visitor($request->actorId);

        return new GetArticleResponse(KnowledgeArticleDetails::of($this->knowledgeAccess->load($reader, $request->articleId)));
    }
}
