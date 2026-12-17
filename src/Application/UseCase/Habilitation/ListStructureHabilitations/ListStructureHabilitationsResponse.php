<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\ListStructureHabilitations;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Habilitation\HabilitationDetails;

final readonly class ListStructureHabilitationsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<HabilitationDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
