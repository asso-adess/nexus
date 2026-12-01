<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\GetAccount;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\ReadModel\Account\AccountDetails;
use App\Domain\ValueObject\Account\AccountId;

/**
 * @implements UseCaseInterface<GetAccountRequest, GetAccountResponse>
 */
final readonly class GetAccountUseCase implements UseCaseInterface
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
    ) {}

    /**
     * @param GetAccountRequest $request
     *
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetAccountResponse
    {
        try {
            $id = AccountId::make($request->accountId);
        } catch (InvalidValueException) {
            throw AccountNotFoundException::withId($request->accountId);
        }

        return new GetAccountResponse(AccountDetails::fromAccount($this->accounts->get($id)));
    }
}
