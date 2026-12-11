<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\VerifySecondFactor;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class VerifySecondFactorRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $code,
    ) {}
}
