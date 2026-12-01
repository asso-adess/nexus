<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\AddActivityEntry;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Activity\ActivityLogEntryDetails;

final readonly class AddActivityEntryResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ActivityLogEntryDetails $readModel,
    ) {}
}
