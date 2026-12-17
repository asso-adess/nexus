<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\AssignVolunteer;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mission\ParticipationDetails;

final readonly class AssignVolunteerResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ParticipationDetails $readModel,
    ) {}
}
