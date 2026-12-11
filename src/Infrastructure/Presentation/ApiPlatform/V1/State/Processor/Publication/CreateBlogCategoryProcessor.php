<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Publication\CreateBlogCategory\CreateBlogCategoryRequest;
use App\Application\UseCase\Publication\CreateBlogCategory\CreateBlogCategoryUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\BlogCategoryOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\CreateBlogCategoryInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<CreateBlogCategoryInput, BlogCategoryOutput>
 */
final readonly class CreateBlogCategoryProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateBlogCategoryUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): BlogCategoryOutput
    {
        return BlogCategoryOutput::fromReadModel($this->useCase->execute(new CreateBlogCategoryRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->names, $data->slug))->readModel);
    }
}
