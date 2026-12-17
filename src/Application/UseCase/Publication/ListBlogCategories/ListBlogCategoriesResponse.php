<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\ListBlogCategories;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\BlogCategoryList;

final readonly class ListBlogCategoriesResponse implements UseCaseResponseInterface
{
    public function __construct(
        public BlogCategoryList $readModel,
    ) {}
}
