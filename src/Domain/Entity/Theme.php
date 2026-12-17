<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Shared\KeywordList;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Theme\ThemeId;

/**
 * A theme of the master referential, shared by the whole ecosystem to classify knowledge
 * (and used by the rule-based assistance through its keywords).
 */
final class Theme
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    public function __construct(
        private ThemeId $id,
        private Slug $code,
        private Label $labelFr,
        private Label $labelEn,
        private KeywordList $keywords,
        private \DateTimeImmutable $createdAt,
    ) {}

    public function update(Label $labelFr, Label $labelEn, KeywordList $keywords): void
    {
        $this->labelFr = $labelFr;
        $this->labelEn = $labelEn;
        $this->keywords = $keywords;
    }

    public function label(string $language): Label
    {
        return 'en' === $language ? $this->labelEn : $this->labelFr;
    }

    public function id(): ThemeId
    {
        return $this->id;
    }

    public function code(): Slug
    {
        return $this->code;
    }

    public function labelFr(): Label
    {
        return $this->labelFr;
    }

    public function labelEn(): Label
    {
        return $this->labelEn;
    }

    public function keywords(): KeywordList
    {
        return $this->keywords;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
