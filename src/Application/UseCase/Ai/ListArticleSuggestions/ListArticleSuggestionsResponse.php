<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\ListArticleSuggestions;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Ai\SuggestionDetails;

final readonly class ListArticleSuggestionsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<SuggestionDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
