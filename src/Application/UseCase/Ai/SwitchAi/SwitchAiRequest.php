<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\SwitchAi;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class SwitchAiRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public bool $enabled,
    ) {}
}
