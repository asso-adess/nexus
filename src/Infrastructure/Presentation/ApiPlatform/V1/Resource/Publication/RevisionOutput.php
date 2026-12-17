<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\RevisionView;

final readonly class RevisionOutput
{
    public function __construct(
        public int $number,
        public string $title,
        public string $body,
        public string $editorName,
        public string $createdAt,
    ) {}

    public static function fromReadModel(RevisionView $revision): self
    {
        return new self($revision->number, $revision->title, $revision->body, $revision->editorName, $revision->createdAt->format(\DATE_ATOM));
    }
}
