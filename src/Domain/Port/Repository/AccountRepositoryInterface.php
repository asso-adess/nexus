<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Account;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\AccountStatus;
use App\Domain\ValueObject\Shared\EmailAddress;

interface AccountRepositoryInterface
{
    /**
     * @throws AccountAlreadyExistsException when the email address is already used
     */
    public function save(Account $account): void;

    /**
     * @throws AccountNotFoundException
     */
    public function get(AccountId $id): Account;

    public function findByEmail(EmailAddress $email): ?Account;

    /**
     * Most recent first; all statuses when $status is null, filtered on the
     * display name or email when $search is given.
     *
     * @return list<Account>
     */
    public function search(?AccountStatus $status = null, ?string $search = null, int $limit = 100): array;

    public function countByStatus(AccountStatus $status): int;
}
