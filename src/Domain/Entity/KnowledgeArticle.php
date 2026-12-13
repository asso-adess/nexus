<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Knowledge\InvalidArticleDecisionException;
use App\Domain\Exception\Knowledge\InvalidQualificationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\ArticleDecisionKind;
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
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ArticleStatus $status = ArticleStatus::Draft;

    private SlugList $themes;

    private \DateTimeImmutable $updatedAt;

    /** The diffusion outside the structure expressly authorised, null when none is. */
    private ?DiffusionLevel $authorisedLevel = null;

    /** Whether a habilitated person allowed an AI provider to process this (public) article. */
    private bool $aiProcessingAllowed = false;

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
        if ($level !== $this->level) {
            $this->authorisedLevel = null;
            $this->aiProcessingAllowed = $this->aiProcessingAllowed && DiffusionLevel::Public === $level;
        }
        $this->level = $level;
        $this->updatedAt = $now;
    }

    /**
     * Applies a decision about the use of the article. Validating the content does not diffuse it
     * outside its structure: this needs an express authorisation, for the article's level.
     *
     * @throws InvalidArticleDecisionException
     */
    public function decide(ArticleDecisionKind $kind, \DateTimeImmutable $now): void
    {
        match ($kind) {
            ArticleDecisionKind::DiffusionAuthorised => $this->authoriseDiffusion(),
            ArticleDecisionKind::DiffusionWithdrawn => $this->withdrawDiffusion(),
            ArticleDecisionKind::AiProcessingAllowed => $this->allowAiProcessing(),
            ArticleDecisionKind::AiProcessingForbidden => $this->forbidAiProcessing(),
        };
        $this->updatedAt = $now;
    }

    /**
     * The level at which the article is actually diffused, null while it is not validated. A
     * validated article meant for the network or the public stays inside its structure until its
     * diffusion is authorised.
     */
    public function effectiveLevel(): ?DiffusionLevel
    {
        if (ArticleStatus::Validated !== $this->status) {
            return null;
        }
        if (!$this->level->goesBeyondItsStructure() || $this->authorisedLevel === $this->level) {
            return $this->level;
        }

        return DiffusionLevel::Structure;
    }

    public function authorisedLevel(): ?DiffusionLevel
    {
        return $this->authorisedLevel;
    }

    public function isAiProcessingAllowed(): bool
    {
        return $this->aiProcessingAllowed;
    }

    /**
     * An AI provider may receive the article only when it is public and its processing was allowed.
     */
    public function mayBeProcessedByAi(): bool
    {
        return DiffusionLevel::Public === $this->level && $this->aiProcessingAllowed;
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

    /**
     * @throws InvalidArticleDecisionException
     */
    private function authoriseDiffusion(): void
    {
        if (!$this->level->goesBeyondItsStructure()) {
            throw InvalidArticleDecisionException::insideItsStructure();
        }
        if (ArticleStatus::Validated !== $this->status) {
            throw InvalidArticleDecisionException::notValidated();
        }
        if ($this->authorisedLevel === $this->level) {
            throw InvalidArticleDecisionException::alreadyDecided();
        }
        $this->authorisedLevel = $this->level;
    }

    /**
     * @throws InvalidArticleDecisionException
     */
    private function withdrawDiffusion(): void
    {
        if (null === $this->authorisedLevel) {
            throw InvalidArticleDecisionException::alreadyDecided();
        }
        $this->authorisedLevel = null;
    }

    /**
     * @throws InvalidArticleDecisionException
     */
    private function allowAiProcessing(): void
    {
        if (DiffusionLevel::Public !== $this->level) {
            throw InvalidArticleDecisionException::aiOnlyForPublicArticles();
        }
        if ($this->aiProcessingAllowed) {
            throw InvalidArticleDecisionException::alreadyDecided();
        }
        $this->aiProcessingAllowed = true;
    }

    /**
     * @throws InvalidArticleDecisionException
     */
    private function forbidAiProcessing(): void
    {
        if (!$this->aiProcessingAllowed) {
            throw InvalidArticleDecisionException::alreadyDecided();
        }
        $this->aiProcessingAllowed = false;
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
