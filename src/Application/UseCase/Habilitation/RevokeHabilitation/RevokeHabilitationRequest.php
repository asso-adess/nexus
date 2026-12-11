<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\RevokeHabilitation;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RevokeHabilitationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $habilitationId,
    ) {}
}
