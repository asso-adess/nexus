<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\CreateBlogCategoryProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication\ListBlogCategoriesProvider;

#[ApiResource(
    shortName: 'BlogCategory',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/blog-categories',
            openapi: new Operation(tags: PublicationResource::TAGS, summary: 'Add a category to the structure\'s blog, named in its languages (administrators of the structure)'),
            security: "is_granted('ROLE_USER')",
            input: CreateBlogCategoryInput::class,
            output: BlogCategoryOutput::class,
            read: false,
            processor: CreateBlogCategoryProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/blog-categories',
            openapi: new Operation(tags: PublicationResource::TAGS, summary: 'Categories of the structure\'s blog'),
            paginationEnabled: false,
            output: BlogCategoryOutput::class,
            provider: ListBlogCategoriesProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class BlogCategoryResource
{
}
