<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Skill;

use App\Domain\Entity\MemberSkill;
use App\Domain\Entity\Skill;

final readonly class MemberSkillDetails
{
    public function __construct(
        public string $id,
        public string $accountId,
        public string $skillCode,
        public string $labelFr,
        public string $labelEn,
        public string $level,
        public string $status,
        public ?\DateTimeImmutable $verifiedAt,
    ) {}

    public static function of(MemberSkill $memberSkill, Skill $skill): self
    {
        return new self(
            $memberSkill->id()->value(),
            $memberSkill->accountId()->value(),
            $skill->code()->value(),
            $skill->labelFr()->value(),
            $skill->labelEn()->value(),
            $memberSkill->level()->value,
            $memberSkill->status()->value,
            $memberSkill->verifiedAt(),
        );
    }
}
