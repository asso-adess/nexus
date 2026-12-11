<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ReviewAccount;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Event\Account\AccountReviewed;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Event\DomainEventPublisherInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ReadModel\Account\AccountDetails;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Decision\DecisionRecordId;

/**
 * A platform administrator validates or rejects a pending account, suspends or
 * reinstates an active one (workflow "account"). Nobody reviews their own account.
 * A suspension also closes every open session of the account.
 * Each decision is kept in the history with its author.
 *
 * @implements UseCaseInterface<ReviewAccountRequest, ReviewAccountResponse>
 */
final readonly class ReviewAccountUseCase implements UseCaseInterface
{
    public const string WORKFLOW = 'account';
    public const array TRANSITIONS = ['validate', 'reject', 'suspend', 'reinstate'];

    public function __construct(
        private AccountRepositoryInterface $accounts,
        private AccessControl $accessControl,
        private WorkflowEngineInterface $workflow,
        private ClockInterface $clock,
        private DomainEventPublisherInterface $events,
        private DecisionRecordRepositoryInterface $decisions,
        private TransactionInterface $transaction,
        private IdGeneratorInterface $idGenerator,
    ) {}

    /**
     * @param ReviewAccountRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws AccountNotFoundException
     * @throws InvalidValueException
     * @throws TransitionNotAllowedException
     */
    public function execute(UseCaseRequestInterface $request): ReviewAccountResponse
    {
        $actor = $this->accessControl->platformAdmin($request->actorId);
        if (!\in_array($request->transition, self::TRANSITIONS, true)) {
            throw new InvalidValueException('Unknown review decision.');
        }
        try {
            $account = $this->accounts->get(AccountId::make($request->accountId));
        } catch (InvalidValueException) {
            throw AccountNotFoundException::withId($request->accountId);
        }
        if ($account->id()->equals($actor->id())) {
            throw ActionNotAllowedException::platformAdministratorsOnly();
        }

        $previous = $account->status();
        $this->workflow->apply(self::WORKFLOW, $account, $request->transition);
        $now = $this->clock->now();
        $account->markReviewed($now);
        if ('suspend' === $request->transition) {
            $account->revokeSessions();
        }
        $record = DecisionRecord::accountReviewed(DecisionRecordId::make($this->idGenerator->generate()), $account->id(), $request->transition, $previous, $account->status(), $actor->id(), $now);
        try {
            $this->transaction->run(function () use ($account, $record): void {
                $this->accounts->save($account);
                $this->decisions->add($record);
            });
        } catch (AccountAlreadyExistsException) {
            throw new \LogicException('An existing account cannot conflict with itself.');
        }
        $this->events->publish(new AccountReviewed($account->id()->value(), $request->transition, $account->status()->value, $now));

        return new ReviewAccountResponse(AccountDetails::fromAccount($account));
    }
}
