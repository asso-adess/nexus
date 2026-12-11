<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\RestorePublicationRevision;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\ManagedPublication;

final readonly class RestorePublicationRevisionResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ManagedPublication $readModel,
    ) {}
}
