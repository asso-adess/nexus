<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\DeactivateSecondFactor;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Account\AccountDetails;

final readonly class DeactivateSecondFactorResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AccountDetails $readModel,
    ) {}
}
