<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\SuggestSummary;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Ai\SuggestionDetails;

final readonly class SuggestSummaryResponse implements UseCaseResponseInterface
{
    public function __construct(
        public SuggestionDetails $readModel,
    ) {}
}
