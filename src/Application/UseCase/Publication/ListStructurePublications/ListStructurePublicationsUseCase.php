<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\ListStructurePublications;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Publication;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\PublicationBoard;
use App\Domain\ReadModel\Publication\BlogCategoryView;
use App\Domain\ReadModel\Publication\ManagedPublication;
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
        private BlogCategoryRepositoryInterface $categories,
        private PublicationViews $views,
        private PublicationAccess $access,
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
            array_map(
                fn (Publication $publication): ManagedPublication => new ManagedPublication($this->views->one($publication), $this->access->transitionsFor($actor, $publication)),
                $this->publications->ofStructure($structure->id()),
            ),
            array_map(
                static fn (BlogCategory $category): BlogCategoryView => BlogCategoryView::of($category, $structure->languages()->default()),
                $this->categories->ofStructure($structure->id()),
            ),
            $this->views->library($structure->id()),
        ));
    }
}
