<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\GrantDelegation;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GrantDelegationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $delegate,
        public string $power,
        public string $object,
        public string $reference,
        public string $startsOn,
        public string $endsOn,
    ) {}
}
