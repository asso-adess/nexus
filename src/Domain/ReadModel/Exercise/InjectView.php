<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Exercise;

use App\Domain\Entity\Inject;

final readonly class InjectView
{
    public function __construct(
        public string $id,
        public string $title,
        public string $message,
        public int $offsetMinutes,
        public string $offsetLabel,
        public ?\DateTimeImmutable $releasedAt,
    ) {}

    public static function of(Inject $inject): self
    {
        return new self($inject->id()->value(), $inject->title()->value(), $inject->message()->value(), $inject->offset()->minutes(), $inject->offset()->label(), $inject->releasedAt());
    }
}
