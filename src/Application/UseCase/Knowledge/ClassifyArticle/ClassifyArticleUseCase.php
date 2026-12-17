<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\ClassifyArticle;

use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Knowledge\KnowledgePresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Theme\ThemeNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\Port\Repository\ThemeRepositoryInterface;
use App\Domain\ValueObject\Shared\SlugList;

/**
 * The author or a coordinator attaches an article to themes of the master referential.
 *
 * @implements UseCaseInterface<ClassifyArticleRequest, ClassifyArticleResponse>
 */
final readonly class ClassifyArticleUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private KnowledgePresenter $presenter,
        private KnowledgeArticleRepositoryInterface $articles,
        private ThemeRepositoryInterface $themes,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ClassifyArticleRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws KnowledgeArticleNotFoundException
     * @throws ThemeNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): ClassifyArticleResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $article = $this->knowledgeAccess->load($actor, $request->articleId);
        if (!$this->knowledgeAccess->canEdit($actor, $article)) {
            throw ActionNotAllowedException::missingRole('coordinator');
        }
        $themes = new SlugList($request->themes);
        foreach ($themes as $code) {
            $this->themes->getByCode($code);
        }
        $article->classify($themes, $this->clock->now());
        $this->articles->save($article);

        return new ClassifyArticleResponse($this->presenter->present($actor, $article));
    }
}
