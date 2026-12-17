<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\ListStructureMandates;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mandate\StructureMandates;

final readonly class ListStructureMandatesResponse implements UseCaseResponseInterface
{
    public function __construct(
        public StructureMandates $readModel,
    ) {}
}
