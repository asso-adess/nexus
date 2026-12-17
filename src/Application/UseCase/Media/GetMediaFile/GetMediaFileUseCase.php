<?php

declare(strict_types=1);

namespace App\Application\UseCase\Media\GetMediaFile;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Media;
use App\Domain\Entity\Publication;
use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Media\MediaStorageInterface;
use App\Domain\Port\Repository\MediaRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ReadModel\Media\MediaFile;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * Serves a file of a media library. A file shown by an online publication of its structure
 * (cover or image of the content) is public; any other file is seen only by the coordinators of
 * its structure, who manage the library. For anyone else it does not exist (404).
 *
 * @implements UseCaseInterface<GetMediaFileRequest, GetMediaFileResponse>
 */
final readonly class GetMediaFileUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private MediaRepositoryInterface $media,
        private PublicationRepositoryInterface $publications,
        private MediaStorageInterface $storage,
        private ClockInterface $clock,
    ) {}

    /**
     * @param GetMediaFileRequest $request
     *
     * @throws ActionNotAllowedException when the signed-in account is inactive
     * @throws MediaNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetMediaFileResponse
    {
        $reader = $this->accessControl->visitor($request->actorId);
        $media = $this->media->getByStorageKey($request->storageKey);
        $public = $this->isShownOnline($media);
        if (!$public && (null === $reader || !$this->accessControl->has($reader, $media->structureId(), HabilitationRole::Coordinator))) {
            throw MediaNotFoundException::withId($request->storageKey);
        }

        return new GetMediaFileResponse(new MediaFile($this->storage->read($media->storageKey()), $media->type()->value, $public));
    }

    private function isShownOnline(Media $media): bool
    {
        foreach ($this->publications->publishedOfStructure($media->structureId(), $this->clock->now()) as $publication) {
            if (self::shows($publication, $media)) {
                return true;
            }
        }

        return false;
    }

    private static function shows(Publication $publication, Media $media): bool
    {
        foreach ($publication->mediaIds() as $id) {
            if ($id->equals($media->id())) {
                return true;
            }
        }

        return false;
    }
}
