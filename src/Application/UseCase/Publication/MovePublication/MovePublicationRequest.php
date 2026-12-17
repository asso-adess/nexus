<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\MovePublication;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class MovePublicationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $publicationId,
        public string $transition,
        public ?string $publishAt = null,
    ) {}
}
