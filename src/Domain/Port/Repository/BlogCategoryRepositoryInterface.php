<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\BlogCategory;
use App\Domain\Exception\Blog\BlogCategoryAlreadyExistsException;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

interface BlogCategoryRepositoryInterface
{
    /**
     * @throws BlogCategoryAlreadyExistsException when the structure already has a category with this slug
     */
    public function save(BlogCategory $category): void;

    /**
     * @throws BlogCategoryNotFoundException
     */
    public function get(BlogCategoryId $id): BlogCategory;

    /**
     * @throws BlogCategoryNotFoundException
     */
    public function getBySlug(StructureId $structureId, Slug $slug): BlogCategory;

    /**
     * Categories of a structure's blog, by slug.
     *
     * @return list<BlogCategory>
     */
    public function ofStructure(StructureId $structureId): array;
}
