<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\RevokeHabilitation;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DecisionRecord;
use App\Domain\Exception\Habilitation\HabilitationNotFoundException;
use App\Domain\Exception\Habilitation\InvalidHabilitationException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\ValueObject\Decision\DecisionRecordId;
use App\Domain\ValueObject\Habilitation\HabilitationId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * An administrator of the structure removes a habilitation; a structure always keeps one administrator.
 * The withdrawal is kept in the history: who lost which role, removed by whom and when.
 *
 * @implements UseCaseInterface<RevokeHabilitationRequest, RevokeHabilitationResponse>
 */
final readonly class RevokeHabilitationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private HabilitationRepositoryInterface $habilitations,
        private DecisionRecordRepositoryInterface $decisions,
        private TransactionInterface $transaction,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param RevokeHabilitationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws HabilitationNotFoundException
     * @throws InvalidHabilitationException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): RevokeHabilitationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $habilitation = $this->habilitations->get(HabilitationId::make($request->habilitationId));
        } catch (InvalidValueException) {
            throw HabilitationNotFoundException::withId($request->habilitationId);
        }
        $this->accessControl->requireAdministrativeRight($actor, $habilitation->structureId(), HabilitationRole::Admin);
        if (HabilitationRole::Admin === $habilitation->role() && 1 === \count($this->habilitations->accountsWithRole($habilitation->structureId(), HabilitationRole::Admin))) {
            throw InvalidHabilitationException::lastAdministrator();
        }
        $record = DecisionRecord::habilitationRevoked(DecisionRecordId::make($this->idGenerator->generate()), $habilitation->accountId(), $habilitation->structureId(), $habilitation->role(), $actor->id(), $this->clock->now());
        $this->transaction->run(function () use ($habilitation, $record): void {
            $this->habilitations->remove($habilitation);
            $this->decisions->add($record);
        });

        return new RevokeHabilitationResponse();
    }
}
