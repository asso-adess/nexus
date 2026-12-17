<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\DeactivateSecondFactor;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class DeactivateSecondFactorRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $code,
    ) {}
}
