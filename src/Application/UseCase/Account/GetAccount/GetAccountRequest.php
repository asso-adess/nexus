<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\GetAccount;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetAccountRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $accountId,
    ) {}
}
