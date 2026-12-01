<?php

declare(strict_types=1);

namespace App\Application\UseCase\Brain\Assist;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Brain\AssistanceReport;

final readonly class AssistResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AssistanceReport $readModel,
    ) {}
}
