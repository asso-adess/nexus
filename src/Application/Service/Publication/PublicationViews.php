<?php

declare(strict_types=1);

namespace App\Application\Service\Publication;

use App\Domain\Entity\Media;
use App\Domain\Entity\Publication;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Media\MediaStorageInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\MediaRepositoryInterface;
use App\Domain\ReadModel\Media\MediaView;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ReadModel\Publication\BlogCategoryView;
use App\Domain\ReadModel\Publication\PublicationDetails;

/**
 * Read models of publications (ADR 0012), with the name of their author and of their category,
 * and the images of their cover and content.
 */
final readonly class PublicationViews
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private BlogCategoryRepositoryInterface $categories,
        private MediaRepositoryInterface $media,
        private MediaStorageInterface $storage,
    ) {}

    /**
     * The media library of a structure, the most recent first.
     *
     * @return list<MediaView>
     */
    public function library(StructureId $structureId): array
    {
        return array_map(fn (Media $media): MediaView => MediaView::of($media, $this->storage->url($media->storageKey())), $this->media->ofStructure($structureId));
    }

    public function one(Publication $publication): PublicationDetails
    {
        try {
            $author = $this->accounts->get($publication->authorId())->displayName()->value();
        } catch (AccountNotFoundException) {
            $author = '';
        }
        $category = null;
        if (null !== $publication->categoryId()) {
            try {
                $category = BlogCategoryView::of($this->categories->get($publication->categoryId()), $publication->language());
            } catch (BlogCategoryNotFoundException) {
            }
        }

        return PublicationDetails::of($publication, $author, $category, array_map(
            fn (Media $media): MediaView => MediaView::of($media, $this->storage->url($media->storageKey())),
            $this->media->byIds($publication->mediaIds()),
        ));
    }

    /**
     * @param list<Publication> $publications
     *
     * @return list<PublicationDetails>
     */
    public function many(array $publications): array
    {
        return array_map($this->one(...), $publications);
    }
}
