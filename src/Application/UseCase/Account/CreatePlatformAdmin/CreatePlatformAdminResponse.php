<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\CreatePlatformAdmin;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Account\AccountDetails;

final readonly class CreatePlatformAdminResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AccountDetails $readModel,
    ) {}
}
