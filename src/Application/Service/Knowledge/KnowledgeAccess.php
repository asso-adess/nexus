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
use App\Domain\ValueObject\Knowledge\ArticleStatus;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;

/**
 * Reading and qualification rules of knowledge articles. The author and the coordinators of the
 * article's structure always read it; others read it once validated, according to its diffusion level.
 * Administering the platform opens no article: only a habilitation does.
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
        if (ArticleStatus::Validated !== $article->status()) {
            return false;
        }
        $level = $article->level();
        if (!$level->requiresAccount()) {
            return true;
        }
        if (null === $reader) {
            return false;
        }
        if ($level->requiresNetworkMembership()) {
            return $this->accessControl->isNetworkMember($reader);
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
     * The author and the coordinators of the structure edit (rewrite, classify) the article.
     */
    public function canEdit(?Account $reader, KnowledgeArticle $article): bool
    {
        return null !== $reader && ($article->isWrittenBy($reader->id()) || $this->canCurate($reader, $article));
    }

    /**
     * The qualification transitions the reader may apply among those enabled by the workflow:
     * the author submits their draft, coordinators submit, request changes, validate (not their own
     * article) and archive.
     *
     * @param list<string> $enabled
     *
     * @return list<string>
     */
    public function allowedTransitions(?Account $reader, KnowledgeArticle $article, array $enabled): array
    {
        if (null === $reader) {
            return [];
        }
        $curator = $this->canCurate($reader, $article);
        $author = $article->isWrittenBy($reader->id());

        return array_values(array_filter($enabled, static fn (string $transition): bool => match ($transition) {
            'submit' => $author || $curator,
            'validate' => $curator && !$author,
            default => $curator,
        }));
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
