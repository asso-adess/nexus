<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Ai\SuggestionAlreadyDecidedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\AiSuggestionId;
use App\Domain\ValueObject\Ai\SuggestionStatus;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A summary proposed by a language model for a knowledge article. It is only a proposal: nothing
 * changes until a human accepts it, and an accepted summary goes into a draft that is qualified again.
 */
final class AiSuggestion
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private SuggestionStatus $status = SuggestionStatus::Proposed;

    private ?AccountId $decidedBy = null;

    private ?\DateTimeImmutable $decidedAt = null;

    public function __construct(
        private AiSuggestionId $id,
        private KnowledgeArticleId $articleId,
        private StructureId $structureId,
        private AccountId $requestedBy,
        private Text $text,
        private Label $provider,
        private \DateTimeImmutable $createdAt,
    ) {}

    /**
     * @throws SuggestionAlreadyDecidedException
     */
    public function decide(bool $accepted, AccountId $by, \DateTimeImmutable $now): void
    {
        if (SuggestionStatus::Proposed !== $this->status) {
            throw SuggestionAlreadyDecidedException::create();
        }
        $this->status = $accepted ? SuggestionStatus::Accepted : SuggestionStatus::Rejected;
        $this->decidedBy = $by;
        $this->decidedAt = $now;
    }

    public function id(): AiSuggestionId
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

    public function requestedBy(): AccountId
    {
        return $this->requestedBy;
    }

    public function text(): Text
    {
        return $this->text;
    }

    public function provider(): Label
    {
        return $this->provider;
    }

    public function status(): SuggestionStatus
    {
        return $this->status;
    }

    public function decidedBy(): ?AccountId
    {
        return $this->decidedBy;
    }

    public function decidedAt(): ?\DateTimeImmutable
    {
        return $this->decidedAt;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
