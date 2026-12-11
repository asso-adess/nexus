<?php

declare(strict_types=1);

namespace App\Application\UseCase\Structure\GetStructure;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Structure\StructureDetails;

final readonly class GetStructureResponse implements UseCaseResponseInterface
{
    public function __construct(
        public StructureDetails $readModel,
    ) {}
}
