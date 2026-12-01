<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\SetAiBudget;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class SetAiBudgetRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public int $monthlyUnits,
    ) {}
}
