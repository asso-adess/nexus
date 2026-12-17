<?php

declare(strict_types=1);

namespace App\Application\UseCase\Membership\DecideApplication;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class DecideApplicationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $applicationId,
        public string $decision,
    ) {}
}
