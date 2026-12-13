<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Document;

use App\Domain\Entity\DocumentEvent;

final readonly class DocumentEventDetails
{
    public function __construct(
        public string $kind,
        public ?int $versionNumber,
        public ?string $previousValue,
        public string $actorName,
        public \DateTimeImmutable $occurredAt,
    ) {}

    public static function of(DocumentEvent $event, string $actorName): self
    {
        return new self($event->kind()->value, $event->versionNumber(), $event->previousValue(), $actorName, $event->occurredAt());
    }
}
