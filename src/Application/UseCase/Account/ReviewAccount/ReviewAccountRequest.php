<?php

declare(strict_types=1);

namespace App\Application\UseCase\Account\ReviewAccount;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ReviewAccountRequest implements UseCaseRequestInterface
{
    /**
     * @param string $transition validate, reject, suspend or reinstate
     */
    public function __construct(
        public string $actorId,
        public string $accountId,
        public string $transition,
    ) {}
}
