<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Media;
use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\ValueObject\Media\MediaId;
use App\Domain\ValueObject\Structure\StructureId;

interface MediaRepositoryInterface
{
    public function save(Media $media): void;

    /**
     * @throws MediaNotFoundException
     */
    public function get(MediaId $id): Media;

    /**
     * @throws MediaNotFoundException
     */
    public function getByStorageKey(string $storageKey): Media;

    /**
     * Media of a structure's library, the most recent first.
     *
     * @return list<Media>
     */
    public function ofStructure(StructureId $structureId): array;

    /**
     * @param list<MediaId> $ids
     *
     * @return array<string, Media> by identifier
     */
    public function byIds(array $ids): array;
}
