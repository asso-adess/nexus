<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\DecideSuggestion;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Ai\SuggestionDetails;

final readonly class DecideSuggestionResponse implements UseCaseResponseInterface
{
    public function __construct(
        public SuggestionDetails $readModel,
    ) {}
}
