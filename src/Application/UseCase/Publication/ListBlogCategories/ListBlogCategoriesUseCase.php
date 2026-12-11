<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\ListBlogCategories;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\BlogCategory;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\BlogCategoryList;
use App\Domain\ReadModel\Publication\BlogCategoryView;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Categories of a structure's blog (anyone: they are shown on its public site).
 *
 * @implements UseCaseInterface<ListBlogCategoriesRequest, ListBlogCategoriesResponse>
 */
final readonly class ListBlogCategoriesUseCase implements UseCaseInterface
{
    public function __construct(
        private StructureRepositoryInterface $structures,
        private BlogCategoryRepositoryInterface $categories,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListBlogCategoriesRequest $request
     *
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListBlogCategoriesResponse
    {
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $language = $structure->languages()->default();

        return new ListBlogCategoriesResponse(new BlogCategoryList(
            $structure->id()->value(),
            array_map(static fn (BlogCategory $category): BlogCategoryView => BlogCategoryView::of($category, $language), $this->categories->ofStructure($structure->id())),
        ));
    }
}
