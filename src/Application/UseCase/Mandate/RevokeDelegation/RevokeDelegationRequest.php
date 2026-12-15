<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\RevokeDelegation;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RevokeDelegationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $delegationId,
    ) {}
}
