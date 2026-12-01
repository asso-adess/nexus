<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\GrantHabilitation;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GrantHabilitationRequest implements UseCaseRequestInterface
{
    /**
     * @param string $account the account id, or its email address
     * @param string $role    member, coordinator or admin
     */
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $account,
        public string $role,
    ) {}
}
