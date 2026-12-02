<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\TranslatePublication;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\PublicationDetails;

final readonly class TranslatePublicationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PublicationDetails $readModel,
    ) {}
}
