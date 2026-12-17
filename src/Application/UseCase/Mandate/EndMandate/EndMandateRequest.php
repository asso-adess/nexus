<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\EndMandate;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class EndMandateRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $mandateId,
        public string $reference,
    ) {}
}
