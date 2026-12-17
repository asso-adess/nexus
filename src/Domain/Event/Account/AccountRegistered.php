<?php

declare(strict_types=1);

namespace App\Domain\Event\Account;

use App\Domain\Event\DomainEvent;

final readonly class AccountRegistered implements DomainEvent
{
    public function __construct(
        public string $accountId,
        private \DateTimeImmutable $occurredAt,
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
