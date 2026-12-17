<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Knowledge;

use App\Domain\Entity\ArticleDecision;

final readonly class ArticleDecisionDetails
{
    public function __construct(
        public string $kind,
        public string $scope,
        public string $decidedBy,
        public string $decidedByName,
        public \DateTimeImmutable $decidedAt,
    ) {}

    public static function of(ArticleDecision $decision, string $decidedByName): self
    {
        return new self($decision->kind()->value, $decision->scope()->value, $decision->decidedBy()->value(), $decidedByName, $decision->decidedAt());
    }
}
