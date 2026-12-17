<?php

declare(strict_types=1);

namespace App\Domain\Event\Account;

use App\Domain\Event\DomainEvent;

/**
 * An administrator validated, rejected, suspended or reinstated an account.
 */
final readonly class AccountReviewed implements DomainEvent
{
    public function __construct(
        public string $accountId,
        public string $transition,
        public string $status,
        private \DateTimeImmutable $occurredAt,
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
