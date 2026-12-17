<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Activity\ActivityLogEntryId;
use App\Domain\ValueObject\Activity\ActivitySource;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Contribution\Duration;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;

/**
 * A line of a volunteer's personal activity log.
 */
final class ActivityLogEntry
{
    private function __construct(
        private ActivityLogEntryId $id,
        private AccountId $accountId,
        private Day $day,
        private Label $title,
        private ?Duration $duration,
        private ActivitySource $source,
        private ?ContributionId $contributionId,
        private \DateTimeImmutable $createdAt,
    ) {}

    public static function fromValidatedContribution(ActivityLogEntryId $id, AccountId $accountId, ContributionId $contributionId, Label $missionTitle, Duration $duration, \DateTimeImmutable $validatedAt): self
    {
        return new self($id, $accountId, Day::of($validatedAt), $missionTitle, $duration, ActivitySource::ValidatedContribution, $contributionId, $validatedAt);
    }

    public static function personal(ActivityLogEntryId $id, AccountId $accountId, Day $day, Label $title, ?Duration $duration, \DateTimeImmutable $now): self
    {
        return new self($id, $accountId, $day, $title, $duration, ActivitySource::Personal, null, $now);
    }

    public function isValidated(): bool
    {
        return ActivitySource::ValidatedContribution === $this->source;
    }

    public function id(): ActivityLogEntryId
    {
        return $this->id;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function day(): Day
    {
        return $this->day;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function duration(): ?Duration
    {
        return $this->duration;
    }

    public function source(): ActivitySource
    {
        return $this->source;
    }

    public function contributionId(): ?ContributionId
    {
        return $this->contributionId;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
