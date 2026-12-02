<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Skill;

use App\Domain\Entity\Skill;

final readonly class SkillDetails
{
    public function __construct(
        public string $id,
        public string $code,
        public string $labelFr,
        public string $labelEn,
    ) {}

    public static function fromSkill(Skill $skill): self
    {
        return new self($skill->id()->value(), $skill->code()->value(), $skill->labelFr()->value(), $skill->labelEn()->value());
    }
}
