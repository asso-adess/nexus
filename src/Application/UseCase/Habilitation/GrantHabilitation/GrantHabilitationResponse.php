<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\GrantHabilitation;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Habilitation\HabilitationDetails;

final readonly class GrantHabilitationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public HabilitationDetails $readModel,
    ) {}
}
