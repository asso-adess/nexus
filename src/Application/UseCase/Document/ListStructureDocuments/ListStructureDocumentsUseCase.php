<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\ListStructureDocuments;

use App\Application\Service\Document\DocumentPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Document\DocumentDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The documents of a structure: those in force for its members, all of them for its coordinators
 * and administrators. Administering the platform opens nothing (ADR 0023).
 *
 * @implements UseCaseInterface<ListStructureDocumentsRequest, ListStructureDocumentsResponse>
 */
final readonly class ListStructureDocumentsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private DocumentRepositoryInterface $documents,
        private DocumentPresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListStructureDocumentsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListStructureDocumentsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Member);
        $documents = [];
        foreach ($this->documents->ofStructure($structure->id()) as $document) {
            $details = $this->presenter->presentOrNull($actor, $document);
            if ($details instanceof DocumentDetails) {
                $documents[] = $details;
            }
        }

        return new ListStructureDocumentsResponse($documents, $this->accessControl->has($actor, $structure->id(), HabilitationRole::Coordinator));
    }
}
