<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\Entity\Publication;

final readonly class PublicationDetails
{
    public function __construct(
        public string $id,
        public string $structureId,
        public string $language,
        public string $title,
        public string $slug,
        public ?string $metaTitle,
        public ?string $metaDescription,
        public string $body,
        public string $status,
        public ?\DateTimeImmutable $publishedAt,
    ) {}

    public static function of(Publication $publication): self
    {
        return new self($publication->id()->value(), $publication->structureId()->value(), $publication->language()->value(), $publication->title()->value(), $publication->slug()->value(), $publication->metaTitle()?->value(), $publication->metaDescription()?->value(), $publication->body()->value(), $publication->status()->value, $publication->publishedAt());
    }
}
