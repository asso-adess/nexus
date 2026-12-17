<?php

declare(strict_types=1);

namespace App\Application\UseCase\Media\ListMedia;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Media;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Media\MediaStorageInterface;
use App\Domain\Port\Repository\MediaRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Media\MediaLibrary;
use App\Domain\ReadModel\Media\MediaView;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The media library of a structure, for its coordinators.
 *
 * @implements UseCaseInterface<ListMediaRequest, ListMediaResponse>
 */
final readonly class ListMediaUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private MediaRepositoryInterface $media,
        private MediaStorageInterface $storage,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListMediaRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListMediaResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Coordinator);

        return new ListMediaResponse(new MediaLibrary(
            $structure->id()->value(),
            $structure->code()->value(),
            array_map(fn (Media $media): MediaView => MediaView::of($media, $this->storage->url($media->storageKey())), $this->media->ofStructure($structure->id())),
        ));
    }
}
