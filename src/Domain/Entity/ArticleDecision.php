<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\ArticleDecisionId;
use App\Domain\ValueObject\Knowledge\ArticleDecisionKind;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * One decision about the use of an article (diffusion outside its structure, AI processing), with
 * the scope it concerned, its author and its date. Append-only: a decision is never changed nor
 * deleted, a new one supersedes it.
 */
final class ArticleDecision
{
    public function __construct(
        private ArticleDecisionId $id,
        private KnowledgeArticleId $articleId,
        private StructureId $structureId,
        private ArticleDecisionKind $kind,
        private DiffusionLevel $scope,
        private AccountId $decidedBy,
        private \DateTimeImmutable $decidedAt,
    ) {}

    public function id(): ArticleDecisionId
    {
        return $this->id;
    }

    public function articleId(): KnowledgeArticleId
    {
        return $this->articleId;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function kind(): ArticleDecisionKind
    {
        return $this->kind;
    }

    public function scope(): DiffusionLevel
    {
        return $this->scope;
    }

    public function decidedBy(): AccountId
    {
        return $this->decidedBy;
    }

    public function decidedAt(): \DateTimeImmutable
    {
        return $this->decidedAt;
    }
}
