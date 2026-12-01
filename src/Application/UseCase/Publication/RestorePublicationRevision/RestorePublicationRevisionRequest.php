<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\RestorePublicationRevision;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RestorePublicationRevisionRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $publicationId,
        public int $number,
    ) {}
}
