<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\ListMyHabilitations;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Habilitation\HabilitationDetails;

final readonly class ListMyHabilitationsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<HabilitationDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
