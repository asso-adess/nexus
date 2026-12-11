<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\ListStructureHabilitations;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\HabilitationPresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The members of a structure and their roles, for its coordinators and administrators only.
 *
 * @implements UseCaseInterface<ListStructureHabilitationsRequest, ListStructureHabilitationsResponse>
 */
final readonly class ListStructureHabilitationsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private HabilitationRepositoryInterface $habilitations,
        private HabilitationPresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListStructureHabilitationsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListStructureHabilitationsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->requireAdministrativeRight($actor, $structure->id(), HabilitationRole::Coordinator);

        return new ListStructureHabilitationsResponse($this->presenter->presentAll($this->habilitations->ofStructure($structure->id())));
    }
}
