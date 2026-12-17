<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\SwitchAi;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Ai\AiUsageReport;

final readonly class SwitchAiResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AiUsageReport $readModel,
    ) {}
}
