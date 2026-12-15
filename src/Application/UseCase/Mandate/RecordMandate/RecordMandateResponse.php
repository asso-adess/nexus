<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\RecordMandate;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mandate\MandateDetails;

final readonly class RecordMandateResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MandateDetails $readModel,
    ) {}
}
