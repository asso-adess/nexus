<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill;

use App\Domain\ReadModel\Skill\MemberSkillDetails;

final readonly class MemberSkillOutput
{
    public function __construct(
        public string $id,
        public string $accountId,
        public string $skillCode,
        public string $labelFr,
        public string $labelEn,
        public string $level,
        public string $status,
        public ?string $verifiedAt,
    ) {}

    public static function fromReadModel(MemberSkillDetails $skill): self
    {
        return new self($skill->id, $skill->accountId, $skill->skillCode, $skill->labelFr, $skill->labelEn, $skill->level, $skill->status, $skill->verifiedAt?->format(\DATE_ATOM));
    }
}
