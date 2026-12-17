<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

final readonly class RevisionView
{
    public function __construct(
        public int $number,
        public string $title,
        public string $body,
        public string $editorName,
        public \DateTimeImmutable $createdAt,
    ) {}
}
