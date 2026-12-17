<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\EditPublication;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\ManagedPublication;

final readonly class EditPublicationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ManagedPublication $readModel,
    ) {}
}
