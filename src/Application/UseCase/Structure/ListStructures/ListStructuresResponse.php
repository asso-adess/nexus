<?php

declare(strict_types=1);

namespace App\Application\UseCase\Structure\ListStructures;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Structure\StructureDetails;

final readonly class ListStructuresResponse implements UseCaseResponseInterface
{
    /**
     * @param list<StructureDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
