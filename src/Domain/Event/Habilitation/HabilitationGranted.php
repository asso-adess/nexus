<?php

declare(strict_types=1);

namespace App\Domain\Event\Habilitation;

use App\Domain\Event\DomainEvent;

final readonly class HabilitationGranted implements DomainEvent
{
    public function __construct(
        public string $habilitationId,
        public string $accountId,
        public string $structureId,
        public string $role,
        private \DateTimeImmutable $occurredAt,
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
