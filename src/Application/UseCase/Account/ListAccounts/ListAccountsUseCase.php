<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ListAccounts;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Account;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\ReadModel\Account\AccountDetails;
use App\Domain\ValueObject\Account\AccountStatus;

/**
 * Accounts to administer, filtered by status and name or email (platform administrators).
 *
 * @implements UseCaseInterface<ListAccountsRequest, ListAccountsResponse>
 */
final readonly class ListAccountsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private AccessControl $accessControl,
    ) {}

    /**
     * @param ListAccountsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): ListAccountsResponse
    {
        $this->accessControl->platformAdmin($request->actorId);
        $status = null === $request->status || '' === $request->status
            ? null
            : (AccountStatus::tryFrom($request->status) ?? throw new InvalidValueException('Unknown account status.'));

        return new ListAccountsResponse(array_map(
            static fn (Account $account): AccountDetails => AccountDetails::fromAccount($account),
            $this->accounts->search($status, $request->search),
        ));
    }
}
