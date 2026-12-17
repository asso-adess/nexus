<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ReviewAccount;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Account\AccountDetails;

final readonly class ReviewAccountResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AccountDetails $readModel,
    ) {}
}
