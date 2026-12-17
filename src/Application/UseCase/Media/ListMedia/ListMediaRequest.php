<?php

declare(strict_types=1);

namespace App\Application\UseCase\Media\ListMedia;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListMediaRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
    ) {}
}
