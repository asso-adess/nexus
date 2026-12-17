<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\ListMyHabilitations;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListMyHabilitationsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
    ) {}
}
