<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Media;
use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\Port\Repository\MediaRepositoryInterface;
use App\Domain\ValueObject\Media\MediaId;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineMediaRepository implements MediaRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Media $media): void
    {
        $this->entityManager->persist($media);
        $this->entityManager->flush();
    }

    public function get(MediaId $id): Media
    {
        return $this->entityManager->find(Media::class, $id->value()) ?? throw MediaNotFoundException::withId($id->value());
    }

    public function getByStorageKey(string $storageKey): Media
    {
        return $this->entityManager->getRepository(Media::class)->findOneBy(['storageKey' => $storageKey]) ?? throw MediaNotFoundException::withId($storageKey);
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Media::class)->findBy(['structureId' => $structureId], ['createdAt' => 'DESC', 'id' => 'DESC']);
    }

    public function byIds(array $ids): array
    {
        if ([] === $ids) {
            return [];
        }
        $found = [];
        foreach ($this->entityManager->getRepository(Media::class)->findBy(['id' => array_map(static fn (MediaId $id): string => $id->value(), $ids)]) as $media) {
            $found[$media->id()->value()] = $media;
        }

        return $found;
    }
}
