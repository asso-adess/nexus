<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\DecideSuggestion;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class DecideSuggestionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $suggestionId,
        public bool $accept,
    ) {}
}
