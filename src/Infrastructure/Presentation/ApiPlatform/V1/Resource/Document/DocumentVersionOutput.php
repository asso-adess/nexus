<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document;

use App\Domain\ReadModel\Document\DocumentVersionDetails;

final readonly class DocumentVersionOutput
{
    public function __construct(
        public string $id,
        public int $number,
        public string $status,
        public string $content,
        public string $authorName,
        public string $createdAt,
        public ?string $effectiveFrom,
    ) {}

    public static function fromReadModel(DocumentVersionDetails $version): self
    {
        return new self($version->id, $version->number, $version->status, $version->content, $version->authorName, $version->createdAt->format(\DATE_ATOM), $version->effectiveFrom?->format(\DATE_ATOM));
    }
}
