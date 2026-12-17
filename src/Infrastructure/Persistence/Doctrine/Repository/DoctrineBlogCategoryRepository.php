<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\BlogCategory;
use App\Domain\Exception\Blog\BlogCategoryAlreadyExistsException;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineBlogCategoryRepository implements BlogCategoryRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(BlogCategory $category): void
    {
        try {
            $this->entityManager->persist($category);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw BlogCategoryAlreadyExistsException::withSlug($category->slug()->value());
        }
    }

    public function get(BlogCategoryId $id): BlogCategory
    {
        return $this->entityManager->find(BlogCategory::class, $id->value()) ?? throw BlogCategoryNotFoundException::withId($id->value());
    }

    public function getBySlug(StructureId $structureId, Slug $slug): BlogCategory
    {
        return $this->entityManager->getRepository(BlogCategory::class)->findOneBy(['structureId' => $structureId, 'slug' => $slug])
            ?? throw BlogCategoryNotFoundException::withSlug($slug->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(BlogCategory::class)->findBy(['structureId' => $structureId], ['slug' => 'ASC']);
    }
}
