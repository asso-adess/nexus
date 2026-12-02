<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Knowledge\InvalidQualificationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\ArticleStatus;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A piece of knowledge written by a member of a structure, read according to its diffusion level.
 */
final class KnowledgeArticle
{
    private ArticleStatus $status = ArticleStatus::Draft;

    private SlugList $themes;

    private \DateTimeImmutable $updatedAt;

    public function __construct(
        private KnowledgeArticleId $id,
        private StructureId $structureId,
        private AccountId $authorId,
        private Label $title,
        private Text $content,
        private DiffusionLevel $level,
        private \DateTimeImmutable $createdAt,
    ) {
        $this->updatedAt = $createdAt;
        $this->themes = SlugList::none();
    }

    /**
     * Attaches the article to themes of the master referential (codes checked by the caller).
     */
    public function classify(SlugList $themes, \DateTimeImmutable $now): void
    {
        $this->themes = $themes;
        $this->updatedAt = $now;
    }

    public function themes(): SlugList
    {
        return $this->themes;
    }

    /**
     * @throws InvalidQualificationException
     */
    public function rewrite(Label $title, Text $content, DiffusionLevel $level, \DateTimeImmutable $now): void
    {
        if (ArticleStatus::Draft !== $this->status) {
            throw InvalidQualificationException::notADraft();
        }
        $this->title = $title;
        $this->content = $content;
        $this->level = $level;
        $this->updatedAt = $now;
    }

    /**
     * The qualification is a human check by someone else than the author.
     *
     * @throws InvalidQualificationException
     */
    public function assertValidatableBy(AccountId $reviewer): void
    {
        if ($this->isWrittenBy($reviewer)) {
            throw InvalidQualificationException::ownArticle();
        }
    }

    public function touch(\DateTimeImmutable $now): void
    {
        $this->updatedAt = $now;
    }

    public function isWrittenBy(AccountId $accountId): bool
    {
        return $this->authorId->equals($accountId);
    }

    public function id(): KnowledgeArticleId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function authorId(): AccountId
    {
        return $this->authorId;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function content(): Text
    {
        return $this->content;
    }

    public function level(): DiffusionLevel
    {
        return $this->level;
    }

    /**
     * Marking store of the "knowledge_article" workflow.
     */
    public function getStatus(): ArticleStatus
    {
        return $this->status;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function setStatus(ArticleStatus $status, array $context = []): void
    {
        $this->status = $status;
    }

    public function status(): ArticleStatus
    {
        return $this->status;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
