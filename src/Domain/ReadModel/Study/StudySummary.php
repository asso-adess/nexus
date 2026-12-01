<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Study;

use App\Domain\Entity\Study;

final readonly class StudySummary
{
    public function __construct(
        public string $id,
        public string $title,
        public string $status,
        public \DateTimeImmutable $updatedAt,
    ) {}

    public static function of(Study $study): self
    {
        return new self($study->id()->value(), $study->title()->value(), $study->status()->value, $study->updatedAt());
    }
}
