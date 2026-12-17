<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Publication\ListBlogCategories\ListBlogCategoriesRequest;
use App\Application\UseCase\Publication\ListBlogCategories\ListBlogCategoriesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\BlogCategoryOutput;

/**
 * @implements ProviderInterface<BlogCategoryOutput>
 */
final readonly class ListBlogCategoriesProvider implements ProviderInterface
{
    public function __construct(
        private ListBlogCategoriesUseCase $useCase,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<BlogCategoryOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(BlogCategoryOutput::fromReadModel(...), $this->useCase->execute(new ListBlogCategoriesRequest($uriVariables['structureId'] ?? ''))->readModel->categories);
    }
}
