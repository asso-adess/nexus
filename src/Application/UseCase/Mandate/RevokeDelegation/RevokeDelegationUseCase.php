<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\RevokeDelegation;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\CompetentAuthority;
use App\Application\Service\Security\MandatePresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mandate\DelegationNotFoundException;
use App\Domain\Exception\Mandate\InvalidMandateException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\ValueObject\Decision\DecisionKind;
use App\Domain\ValueObject\Decision\DecisionRecordId;
use App\Domain\ValueObject\Mandate\DelegationId;

/**
 * A delegation is revoked by who gave it, by who holds the delegated power by mandate today (the
 * successor of who gave it), or by the delegate who gives it up. It stays in the history.
 *
 * @implements UseCaseInterface<RevokeDelegationRequest, RevokeDelegationResponse>
 */
final readonly class RevokeDelegationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private CompetentAuthority $authority,
        private MandateRepositoryInterface $mandates,
        private DecisionRecordRepositoryInterface $decisions,
        private TransactionInterface $transaction,
        private MandatePresenter $presenter,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param RevokeDelegationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws DelegationNotFoundException
     * @throws InvalidMandateException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): RevokeDelegationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $delegation = $this->mandates->getDelegation(DelegationId::make($request->delegationId, $this->idValidator));
        } catch (InvalidValueException) {
            throw DelegationNotFoundException::withId($request->delegationId);
        }
        $involved = $actor->id()->equals($delegation->delegatorId()) || $actor->id()->equals($delegation->delegateId());
        if (!$involved && null === $this->authority->mandateGiving($actor, $delegation->structureId(), $delegation->power())) {
            throw ActionNotAllowedException::competentAuthorityOnly();
        }
        $now = $this->clock->now();
        $delegation->revoke($actor->id(), $now);
        $record = DecisionRecord::delegation(DecisionRecordId::make($this->idGenerator->generate()), DecisionKind::DelegationRevoked, $delegation, $actor->id(), $now);
        $this->transaction->run(function () use ($delegation, $record): void {
            $this->mandates->saveDelegation($delegation);
            $this->decisions->add($record);
        });

        return new RevokeDelegationResponse($this->presenter->delegation($delegation));
    }
}
