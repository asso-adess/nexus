<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill;

use App\Domain\ReadModel\Skill\SkillDetails;

final readonly class SkillOutput
{
    public function __construct(
        public string $id,
        public string $code,
        public string $labelFr,
        public string $labelEn,
    ) {}

    public static function fromReadModel(SkillDetails $skill): self
    {
        return new self($skill->id, $skill->code, $skill->labelFr, $skill->labelEn);
    }
}
