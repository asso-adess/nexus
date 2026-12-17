<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetNetworkBlog;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetNetworkBlogRequest implements UseCaseRequestInterface
{
    public function __construct(
        public ?string $country = null,
        public ?string $language = null,
    ) {}
}
