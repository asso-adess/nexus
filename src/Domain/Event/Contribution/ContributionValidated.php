<?php

declare(strict_types=1);

namespace App\Domain\Event\Contribution;

use App\Domain\Event\DomainEvent;

final readonly class ContributionValidated implements DomainEvent
{
    public function __construct(
        public string $contributionId,
        public string $accountId,
        public string $missionId,
        public string $structureId,
        public int $minutes,
        private \DateTimeImmutable $occurredAt,
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
