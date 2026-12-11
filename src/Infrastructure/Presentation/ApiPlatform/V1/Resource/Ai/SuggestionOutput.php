<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai;

use App\Domain\ReadModel\Ai\SuggestionDetails;

final readonly class SuggestionOutput
{
    public function __construct(
        public string $id,
        public string $articleId,
        public string $text,
        public string $provider,
        public string $status,
        public string $createdAt,
    ) {}

    public static function fromReadModel(SuggestionDetails $suggestion): self
    {
        return new self($suggestion->id, $suggestion->articleId, $suggestion->text, $suggestion->provider, $suggestion->status, $suggestion->createdAt->format(\DATE_ATOM));
    }
}
