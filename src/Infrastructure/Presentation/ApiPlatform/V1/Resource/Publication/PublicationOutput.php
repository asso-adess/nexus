<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\PublicationDetails;

final readonly class PublicationOutput
{
    public function __construct(
        public string $id,
        public string $language,
        public string $title,
        public string $slug,
        public ?string $metaTitle,
        public ?string $metaDescription,
        public string $body,
        public string $status,
        public ?string $publishedAt,
    ) {}

    public static function fromReadModel(PublicationDetails $publication): self
    {
        return new self($publication->id, $publication->language, $publication->title, $publication->slug, $publication->metaTitle, $publication->metaDescription, $publication->body, $publication->status, $publication->publishedAt?->format(\DATE_ATOM));
    }
}
