<?php

declare(strict_types=1);

namespace App\Application\UseCase\Decision\ListAccountDecisions;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Decision\DecisionRecordDetails;

final readonly class ListAccountDecisionsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<DecisionRecordDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
