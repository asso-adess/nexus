<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\RevokeDelegation;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mandate\DelegationDetails;

final readonly class RevokeDelegationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public DelegationDetails $readModel,
    ) {}
}
