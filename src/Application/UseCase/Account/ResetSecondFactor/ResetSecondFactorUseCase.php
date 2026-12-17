<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ResetSecondFactor;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Account\InvalidSecondFactorException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\ReadModel\Account\AccountDetails;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Decision\DecisionRecordId;

/**
 * A platform administrator removes the second factor of another account (lost device). Its open
 * sessions are closed, and the decision is kept in the account history.
 *
 * @implements UseCaseInterface<ResetSecondFactorRequest, ResetSecondFactorResponse>
 */
final readonly class ResetSecondFactorUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private DecisionRecordRepositoryInterface $decisions,
        private TransactionInterface $transaction,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ResetSecondFactorRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws AccountNotFoundException
     * @throws InvalidSecondFactorException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): ResetSecondFactorResponse
    {
        $actor = $this->accessControl->platformAdmin($request->actorId);
        if ($actor->id()->value() === $request->accountId) {
            throw ActionNotAllowedException::ownSecondFactor();
        }
        try {
            $account = $this->accounts->get(AccountId::make($request->accountId));
        } catch (InvalidValueException) {
            throw AccountNotFoundException::withId($request->accountId);
        }
        if (!$account->hasSecondFactor()) {
            throw InvalidSecondFactorException::notActive();
        }

        $account->removeSecondFactor();
        $account->revokeSessions();
        $record = DecisionRecord::secondFactorReset(DecisionRecordId::make($this->idGenerator->generate()), $account->id(), $actor->id(), $this->clock->now());
        try {
            $this->transaction->run(function () use ($account, $record): void {
                $this->accounts->save($account);
                $this->decisions->add($record);
            });
        } catch (AccountAlreadyExistsException) {
            throw new \LogicException('An existing account cannot conflict with itself.');
        }

        return new ResetSecondFactorResponse(AccountDetails::fromAccount($account));
    }
}
