<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\ListSkills;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Skill\SkillDetails;

final readonly class ListSkillsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<SkillDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
