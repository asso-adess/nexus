<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ReleaseInject;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ReleaseInjectRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $injectId,
    ) {}
}
