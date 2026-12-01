<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study;

use App\Domain\ReadModel\Study\StudySummary;

final readonly class StudySummaryOutput
{
    public function __construct(
        public string $id,
        public string $title,
        public string $status,
        public string $updatedAt,
    ) {}

    public static function fromReadModel(StudySummary $study): self
    {
        return new self($study->id, $study->title, $study->status, $study->updatedAt->format(\DATE_ATOM));
    }
}
