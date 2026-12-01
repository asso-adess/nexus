<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\ListStructurePublications;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\PublicationBoard;
use App\Domain\ReadModel\Publication\PublicationDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Drafts and published items of a structure's site, for its coordinators.
 *
 * @implements UseCaseInterface<ListStructurePublicationsRequest, ListStructurePublicationsResponse>
 */
final readonly class ListStructurePublicationsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private PublicationRepositoryInterface $publications,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListStructurePublicationsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListStructurePublicationsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Coordinator);

        return new ListStructurePublicationsResponse(new PublicationBoard(
            $structure->id()->value(),
            $structure->code()->value(),
            $this->accessControl->has($actor, $structure->id(), HabilitationRole::Admin),
            $structure->languages()->codes(),
            array_map(PublicationDetails::of(...), $this->publications->ofStructure($structure->id())),
        ));
    }
}
