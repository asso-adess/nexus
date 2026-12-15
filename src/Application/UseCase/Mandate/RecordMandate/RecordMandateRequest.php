<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\RecordMandate;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RecordMandateRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $account,
        public string $function,
        public string $basis,
        public string $designationReference,
        public string $startsOn,
        public ?string $endsOn = null,
        public bool $signingPower = false,
    ) {}
}
