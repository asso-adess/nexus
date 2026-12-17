<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ListAccounts;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListAccountsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public ?string $status = null,
        public ?string $search = null,
    ) {}
}
