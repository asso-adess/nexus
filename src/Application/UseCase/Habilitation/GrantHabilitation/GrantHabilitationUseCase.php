<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\GrantHabilitation;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\HabilitationPresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Entity\Habilitation;
use App\Domain\Event\Habilitation\HabilitationGranted;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Habilitation\InvalidHabilitationException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Event\DomainEventPublisherInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Decision\DecisionRecordId;
use App\Domain\ValueObject\Habilitation\HabilitationId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An administrator of a structure gives a role in that structure to an active
 * account, or changes it. They manage their own structure only, and never their
 * own habilitation: nobody grants themselves an access. Each decision is kept
 * in the history, with the role it replaces.
 *
 * @implements UseCaseInterface<GrantHabilitationRequest, GrantHabilitationResponse>
 */
final readonly class GrantHabilitationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private StructureRepositoryInterface $structures,
        private HabilitationRepositoryInterface $habilitations,
        private DecisionRecordRepositoryInterface $decisions,
        private TransactionInterface $transaction,
        private HabilitationPresenter $presenter,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
        private DomainEventPublisherInterface $events,
    ) {}

    /**
     * @param GrantHabilitationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     * @throws InvalidHabilitationException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): GrantHabilitationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->requireAdministrativeRight($actor, $structure->id(), HabilitationRole::Admin);
        $role = HabilitationRole::tryFrom($request->role) ?? throw new InvalidValueException('The role must be member, coordinator or admin.');

        $account = str_contains($request->account, '@')
            ? ($this->accounts->findByEmail(new EmailAddress($request->account)) ?? throw AccountNotFoundException::withEmail())
            : $this->accounts->get(AccountId::make($request->account, $this->idValidator));
        if ($account->id()->equals($actor->id())) {
            throw ActionNotAllowedException::selfGrant();
        }
        if (!$account->isActive()) {
            throw InvalidHabilitationException::inactiveAccount();
        }

        $now = $this->clock->now();
        $habilitation = $this->habilitations->find($account->id(), $structure->id());
        $previous = $habilitation?->role();
        if (null === $habilitation) {
            $habilitation = new Habilitation(HabilitationId::make($this->idGenerator->generate()), $account->id(), $structure->id(), $role, $actor->id(), $now);
        } else {
            $habilitation->changeRole($role, $actor->id(), $now);
        }
        $record = DecisionRecord::habilitationGranted(DecisionRecordId::make($this->idGenerator->generate()), $account->id(), $structure->id(), $previous, $role, $actor->id(), $now);
        $this->transaction->run(function () use ($habilitation, $record): void {
            $this->habilitations->save($habilitation);
            $this->decisions->add($record);
        });
        $this->events->publish(new HabilitationGranted($habilitation->id()->value(), $account->id()->value(), $structure->id()->value(), $role->value, $now));

        return new GrantHabilitationResponse($this->presenter->present($habilitation));
    }
}
