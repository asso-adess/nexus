<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\EndMandate;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\MandatePresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mandate\InvalidMandateException;
use App\Domain\Exception\Mandate\MandateNotFoundException;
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
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Shared\Label;

/**
 * An administrator records the end of a mandate before its term (resignation, revocation,
 * replacement), from the decision whose reference is kept. Nobody ends their own mandate here.
 * The delegations given from it lapse with it. Nothing is erased.
 *
 * @implements UseCaseInterface<EndMandateRequest, EndMandateResponse>
 */
final readonly class EndMandateUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private MandateRepositoryInterface $mandates,
        private DecisionRecordRepositoryInterface $decisions,
        private TransactionInterface $transaction,
        private MandatePresenter $presenter,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param EndMandateRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws MandateNotFoundException
     * @throws InvalidMandateException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): EndMandateResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $mandate = $this->mandates->get(MandateId::make($request->mandateId, $this->idValidator));
        } catch (InvalidValueException) {
            throw MandateNotFoundException::withId($request->mandateId);
        }
        $this->accessControl->requireAdministrativeRight($actor, $mandate->structureId(), HabilitationRole::Admin);
        if ($mandate->accountId()->equals($actor->id())) {
            throw ActionNotAllowedException::ownMandate();
        }
        $now = $this->clock->now();
        $mandate->end($actor->id(), new Label($request->reference, 190), $now);
        $record = DecisionRecord::mandate(DecisionRecordId::make($this->idGenerator->generate()), DecisionKind::MandateEnded, $mandate, $actor->id(), $now);
        $this->transaction->run(function () use ($mandate, $record): void {
            $this->mandates->save($mandate);
            $this->decisions->add($record);
        });

        return new EndMandateResponse($this->presenter->mandate($mandate));
    }
}
