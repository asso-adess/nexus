<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\PublishPublication;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class PublishPublicationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $publicationId,
    ) {}
}
