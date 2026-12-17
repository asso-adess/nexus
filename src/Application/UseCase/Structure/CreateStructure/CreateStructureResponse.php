<?php

declare(strict_types=1);

namespace App\Application\UseCase\Structure\CreateStructure;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Structure\StructureDetails;

final readonly class CreateStructureResponse implements UseCaseResponseInterface
{
    public function __construct(
        public StructureDetails $readModel,
    ) {}
}
