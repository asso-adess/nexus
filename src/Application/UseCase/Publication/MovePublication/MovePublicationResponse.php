<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\MovePublication;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\ManagedPublication;

final readonly class MovePublicationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ManagedPublication $readModel,
    ) {}
}
