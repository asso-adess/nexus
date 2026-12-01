<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\GetAiUsage;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Ai\AiUsageReport;

final readonly class GetAiUsageResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AiUsageReport $readModel,
    ) {}
}
