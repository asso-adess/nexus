<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document;

use App\Domain\ReadModel\Document\DocumentEventDetails;

final readonly class DocumentEventOutput
{
    public function __construct(
        public string $kind,
        public ?int $versionNumber,
        public ?string $previousValue,
        public string $actorName,
        public string $occurredAt,
    ) {}

    public static function fromReadModel(DocumentEventDetails $event): self
    {
        return new self($event->kind, $event->versionNumber, $event->previousValue, $event->actorName, $event->occurredAt->format(\DATE_ATOM));
    }
}
