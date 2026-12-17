<?php

declare(strict_types=1);

namespace App\Application\UseCase\Membership\DecideApplication;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Membership\MembershipApplicationDetails;

final readonly class DecideApplicationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MembershipApplicationDetails $readModel,
    ) {}
}
