<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\CreateBlogCategory;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\BlogCategoryView;

final readonly class CreateBlogCategoryResponse implements UseCaseResponseInterface
{
    public function __construct(
        public BlogCategoryView $readModel,
    ) {}
}
