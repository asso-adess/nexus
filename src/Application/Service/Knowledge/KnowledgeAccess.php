<?php

declare(strict_types=1);

namespace App\Application\Service\Knowledge;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;

/**
 * Reading rules of knowledge articles, according to their diffusion level. The author and the
 * coordinators of the article's structure always read it.
 */
final readonly class KnowledgeAccess
{
    public function __construct(
        private KnowledgeArticleRepositoryInterface $articles,
        private AccessControl $accessControl,
    ) {}

    public function canRead(?Account $reader, KnowledgeArticle $article): bool
    {
        if (null !== $reader && ($article->isWrittenBy($reader->id()) || $this->canCurate($reader, $article))) {
            return true;
        }
        $level = $article->level();
        if (!$level->requiresAccount()) {
            return true;
        }
        if (null === $reader) {
            return false;
        }
        $role = $level->requiredRole();

        return null === $role || $this->accessControl->has($reader, $article->structureId(), $role);
    }

    /**
     * Coordinators of the article's structure review and validate it.
     */
    public function canCurate(Account $reader, KnowledgeArticle $article): bool
    {
        return $this->accessControl->has($reader, $article->structureId(), HabilitationRole::Coordinator);
    }

    /**
     * @throws KnowledgeArticleNotFoundException
     */
    public function load(?Account $reader, string $articleId): KnowledgeArticle
    {
        try {
            $article = $this->articles->get(KnowledgeArticleId::make($articleId));
        } catch (InvalidValueException) {
            throw KnowledgeArticleNotFoundException::withId($articleId);
        }
        if (!$this->canRead($reader, $article)) {
            throw KnowledgeArticleNotFoundException::withId($articleId);
        }

        return $article;
    }

    /**
     * @param list<KnowledgeArticle> $articles
     *
     * @return list<KnowledgeArticle>
     */
    public function readable(?Account $reader, array $articles): array
    {
        return array_values(array_filter($articles, fn (KnowledgeArticle $article): bool => $this->canRead($reader, $article)));
    }
}
