<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Ai;

use App\Domain\Entity\AiSuggestion;

final readonly class SuggestionDetails
{
    public function __construct(
        public string $id,
        public string $articleId,
        public string $text,
        public string $provider,
        public string $status,
        public \DateTimeImmutable $createdAt,
    ) {}

    public static function of(AiSuggestion $suggestion): self
    {
        return new self($suggestion->id()->value(), $suggestion->articleId()->value(), $suggestion->text()->value(), $suggestion->provider()->value(), $suggestion->status()->value, $suggestion->createdAt());
    }
}
