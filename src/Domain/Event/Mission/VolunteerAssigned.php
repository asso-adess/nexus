<?php

declare(strict_types=1);

namespace App\Domain\Event\Mission;

use App\Domain\Event\DomainEvent;

final readonly class VolunteerAssigned implements DomainEvent
{
    public function __construct(
        public string $missionId,
        public string $accountId,
        public string $missionTitle,
        private \DateTimeImmutable $occurredAt,
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
