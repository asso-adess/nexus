<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ResetSecondFactor;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ResetSecondFactorRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $accountId,
    ) {}
}
