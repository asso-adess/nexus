<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ProposeSecondFactor;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ProposeSecondFactorRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
    ) {}
}
