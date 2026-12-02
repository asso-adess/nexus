<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublication;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\PublicationEditor;

final readonly class GetPublicationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PublicationEditor $readModel,
    ) {}
}
