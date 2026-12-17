<?php

declare(strict_types=1);

namespace App\Application\UseCase\Decision\ListStructureDecisions;

use App\Application\Service\Decision\DecisionRecordPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\DecisionRecordRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The history of the membership and habilitation decisions of a structure, for its administrators.
 *
 * @implements UseCaseInterface<ListStructureDecisionsRequest, ListStructureDecisionsResponse>
 */
final readonly class ListStructureDecisionsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private DecisionRecordRepositoryInterface $decisions,
        private DecisionRecordPresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListStructureDecisionsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListStructureDecisionsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->requireAdministrativeRight($actor, $structure->id(), HabilitationRole::Admin);

        return new ListStructureDecisionsResponse($this->presenter->presentAll($this->decisions->ofStructure($structure->id())));
    }
}
