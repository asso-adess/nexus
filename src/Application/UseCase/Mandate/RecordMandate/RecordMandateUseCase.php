<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\RecordMandate;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\MandatePresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Entity\Mandate;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mandate\InvalidMandateException;
use App\Domain\Exception\Mandate\MandateAlreadyExistsException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Decision\DecisionKind;
use App\Domain\ValueObject\Decision\DecisionRecordId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Mandate\MandateBasis;
use App\Domain\ValueObject\Mandate\MandateFunction;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An administrator records that a person holds a function in a structure, from the proof of their
 * designation: the administration records the decision of the competent instance, it does not take
 * it. Nobody records their own mandate. A function held by one person at a time is not recorded
 * twice, and a mandate prepared on the 2027 target texts gives no power.
 *
 * @implements UseCaseInterface<RecordMandateRequest, RecordMandateResponse>
 */
final readonly class RecordMandateUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private StructureRepositoryInterface $structures,
        private MandateRepositoryInterface $mandates,
        private DecisionRecordRepositoryInterface $decisions,
        private TransactionInterface $transaction,
        private MandatePresenter $presenter,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param RecordMandateRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     * @throws InvalidMandateException
     * @throws MandateAlreadyExistsException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): RecordMandateResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->requireAdministrativeRight($actor, $structure->id(), HabilitationRole::Admin);

        $function = MandateFunction::tryFrom($request->function) ?? throw InvalidMandateException::unknownFunction();
        if (!$function->existsIn($structure->type())) {
            throw InvalidMandateException::functionNotInThisStructure();
        }
        $basis = MandateBasis::tryFrom($request->basis) ?? throw InvalidMandateException::unknownBasis();
        $account = str_contains($request->account, '@')
            ? ($this->accounts->findByEmail(new EmailAddress($request->account)) ?? throw AccountNotFoundException::withEmail())
            : $this->accounts->get(AccountId::make($request->account, $this->idValidator));
        if ($account->id()->equals($actor->id())) {
            throw ActionNotAllowedException::ownMandate();
        }
        if (!$account->isActive()) {
            throw InvalidMandateException::inactiveAccount();
        }

        $now = $this->clock->now();
        $mandate = Mandate::record(
            MandateId::make($this->idGenerator->generate()),
            $account->id(),
            $structure->id(),
            $function,
            $basis,
            new Label($request->designationReference, 190),
            new Day($request->startsOn),
            null === $request->endsOn || '' === $request->endsOn ? null : new Day($request->endsOn),
            $request->signingPower,
            $actor->id(),
            $now,
        );
        foreach ($this->mandates->ofStructure($structure->id()) as $existing) {
            if ($existing->function() !== $function || $existing->basis() !== $basis || \in_array($existing->statusAt($now), ['ended', 'expired'], true)) {
                continue;
            }
            if ($existing->accountId()->equals($account->id())) {
                throw MandateAlreadyExistsException::sameHolder();
            }
            if ($function->isSingleHolder()) {
                throw MandateAlreadyExistsException::functionAlreadyHeld();
            }
        }
        $record = DecisionRecord::mandate(DecisionRecordId::make($this->idGenerator->generate()), DecisionKind::MandateRecorded, $mandate, $actor->id(), $now);
        $this->transaction->run(function () use ($mandate, $record): void {
            $this->mandates->save($mandate);
            $this->decisions->add($record);
        });

        return new RecordMandateResponse($this->presenter->mandate($mandate));
    }
}
