<?php

declare(strict_types=1);

namespace App\Application\UseCase\Membership\ListApplications;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Membership\MembershipApplicationDetails;

final readonly class ListApplicationsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<MembershipApplicationDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
