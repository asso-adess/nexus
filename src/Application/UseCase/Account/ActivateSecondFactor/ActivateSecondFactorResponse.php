<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ActivateSecondFactor;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Account\RecoveryCodeList;

final readonly class ActivateSecondFactorResponse implements UseCaseResponseInterface
{
    public function __construct(
        public RecoveryCodeList $readModel,
    ) {}
}
