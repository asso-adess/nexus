<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\WritePublication;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\PublicationDetails;

final readonly class WritePublicationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PublicationDetails $readModel,
    ) {}
}
