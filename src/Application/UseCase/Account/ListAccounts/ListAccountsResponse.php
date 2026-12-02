<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ListAccounts;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Account\AccountDetails;

final readonly class ListAccountsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<AccountDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
