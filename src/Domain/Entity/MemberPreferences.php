<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Preference\Availability;
use App\Domain\ValueObject\Preference\DigestFrequency;
use App\Domain\ValueObject\Preference\QuietHours;

/**
 * How and when a member wants to be solicited.
 */
final class MemberPreferences
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ?\DateTimeImmutable $lastDigestAt = null;

    public function __construct(
        private AccountId $accountId,
        private DigestFrequency $digestFrequency,
        private ?QuietHours $quietHours,
        private Availability $availability,
    ) {}

    /**
     * What a member gets until they set their preferences: a weekly digest, no quiet hours.
     */
    public static function defaults(AccountId $accountId): self
    {
        return new self($accountId, DigestFrequency::Weekly, null, Availability::Available);
    }

    public function update(DigestFrequency $digestFrequency, ?QuietHours $quietHours, Availability $availability): void
    {
        $this->digestFrequency = $digestFrequency;
        $this->quietHours = $quietHours;
        $this->availability = $availability;
    }

    public function isQuietAt(\DateTimeImmutable $moment): bool
    {
        return true === $this->quietHours?->contains((int) $moment->setTimezone(new \DateTimeZone('UTC'))->format('G'));
    }

    public function isDigestDue(\DateTimeImmutable $now): bool
    {
        $interval = $this->digestFrequency->interval();
        if (null === $interval || $this->isQuietAt($now)) {
            return false;
        }

        return null === $this->lastDigestAt || $this->lastDigestAt->add($interval) <= $now;
    }

    public function digestSent(\DateTimeImmutable $now): void
    {
        $this->lastDigestAt = $now;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function digestFrequency(): DigestFrequency
    {
        return $this->digestFrequency;
    }

    public function quietHours(): ?QuietHours
    {
        return $this->quietHours;
    }

    public function availability(): Availability
    {
        return $this->availability;
    }

    public function lastDigestAt(): ?\DateTimeImmutable
    {
        return $this->lastDigestAt;
    }
}
