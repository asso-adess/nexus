<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\ListStructureMandates;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\MandatePresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The functions held in a structure and the delegations given from them, with their proofs and
 * their history: for who administers the structure or the platform (an administrative right), and
 * for the people who hold a function or a delegation there.
 *
 * @implements UseCaseInterface<ListStructureMandatesRequest, ListStructureMandatesResponse>
 */
final readonly class ListStructureMandatesUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private MandateRepositoryInterface $mandates,
        private MandatePresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListStructureMandatesRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListStructureMandatesResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        if (!$this->accessControl->hasAdministrativeRight($actor, $structure->id(), HabilitationRole::Admin)) {
            $involved = false;
            foreach ($this->mandates->ofAccount($actor->id()) as $mandate) {
                $involved = $involved || $mandate->structureId()->equals($structure->id());
            }
            foreach ($this->mandates->delegationsTo($actor->id()) as $delegation) {
                $involved = $involved || $delegation->structureId()->equals($structure->id());
            }
            if (!$involved) {
                throw ActionNotAllowedException::missingRole(HabilitationRole::Admin->value);
            }
        }

        return new ListStructureMandatesResponse($this->presenter->structure($actor, $structure->id()));
    }
}
