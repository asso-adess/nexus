<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\DecideArticleUse;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class DecideArticleUseRequest implements UseCaseRequestInterface
{
    /**
     * @param string $decision authorise_diffusion, withdraw_diffusion, allow_ai or forbid_ai
     */
    public function __construct(
        public string $actorId,
        public string $articleId,
        public string $decision,
    ) {}
}
