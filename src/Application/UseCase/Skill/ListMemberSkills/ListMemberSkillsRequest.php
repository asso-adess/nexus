<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\ListMemberSkills;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListMemberSkillsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $accountId,
    ) {}
}
