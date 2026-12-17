<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublication;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetPublicationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $publicationId,
    ) {}
}
