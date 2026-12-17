<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\ListStructurePublications;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\PublicationBoard;

final readonly class ListStructurePublicationsResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PublicationBoard $readModel,
    ) {}
}
