<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ProposeSecondFactor;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Account\SecondFactorEnrollment;

final readonly class ProposeSecondFactorResponse implements UseCaseResponseInterface
{
    public function __construct(
        public SecondFactorEnrollment $readModel,
    ) {}
}
