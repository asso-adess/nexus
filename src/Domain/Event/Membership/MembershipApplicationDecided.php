<?php

declare(strict_types=1);

namespace App\Domain\Event\Membership;

use App\Domain\Event\DomainEvent;

final readonly class MembershipApplicationDecided implements DomainEvent
{
    public function __construct(
        public string $applicationId,
        public string $accountId,
        public string $structureId,
        public bool $accepted,
        private \DateTimeImmutable $occurredAt,
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
