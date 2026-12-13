<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Study\InvalidStudyException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Study\StudyId;
use App\Domain\ValueObject\Study\StudyStatus;

/**
 * A collaborative study: a lead states a problem, contributors write the analysis, a coordinator
 * other than the lead validates it, and the validated study is published as a knowledge article.
 */
final class Study
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private StudyStatus $status = StudyStatus::Draft;

    private ?Text $analysis = null;

    private ?KnowledgeArticleId $articleId = null;

    private \DateTimeImmutable $updatedAt;

    public function __construct(
        private StudyId $id,
        private StructureId $structureId,
        private AccountId $leadId,
        private Label $title,
        private Text $problem,
        private \DateTimeImmutable $createdAt,
    ) {
        $this->updatedAt = $createdAt;
    }

    /**
     * @throws InvalidStudyException
     */
    public function writeAnalysis(Text $analysis, \DateTimeImmutable $now): void
    {
        if (StudyStatus::Draft !== $this->status) {
            throw InvalidStudyException::notADraft();
        }
        $this->analysis = $analysis;
        $this->updatedAt = $now;
    }

    /**
     * @throws InvalidStudyException
     */
    public function assertSubmittable(): void
    {
        if (null === $this->analysis) {
            throw InvalidStudyException::noAnalysis();
        }
    }

    /**
     * The validation is a human check by someone else than the lead.
     *
     * @throws InvalidStudyException
     */
    public function assertReviewableBy(AccountId $reviewer): void
    {
        if ($this->isLedBy($reviewer)) {
            throw InvalidStudyException::ownStudy();
        }
    }

    public function publishedAs(KnowledgeArticleId $articleId, \DateTimeImmutable $now): void
    {
        $this->articleId = $articleId;
        $this->updatedAt = $now;
    }

    public function touch(\DateTimeImmutable $now): void
    {
        $this->updatedAt = $now;
    }

    public function isLedBy(AccountId $accountId): bool
    {
        return $this->leadId->equals($accountId);
    }

    public function id(): StudyId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function leadId(): AccountId
    {
        return $this->leadId;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function problem(): Text
    {
        return $this->problem;
    }

    public function analysis(): ?Text
    {
        return $this->analysis;
    }

    public function articleId(): ?KnowledgeArticleId
    {
        return $this->articleId;
    }

    /**
     * Marking store of the "study" workflow.
     */
    public function getStatus(): StudyStatus
    {
        return $this->status;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function setStatus(StudyStatus $status, array $context = []): void
    {
        $this->status = $status;
    }

    public function status(): StudyStatus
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
