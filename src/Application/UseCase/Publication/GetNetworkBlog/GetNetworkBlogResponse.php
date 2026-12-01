<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetNetworkBlog;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\NetworkBlog;

final readonly class GetNetworkBlogResponse implements UseCaseResponseInterface
{
    public function __construct(
        public NetworkBlog $readModel,
    ) {}
}
