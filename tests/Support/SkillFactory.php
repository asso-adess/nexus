<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Domain\Entity\Skill;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Skill\SkillId;
use Symfony\Component\Uid\Uuid;

/**
 * Fills the skills referential.
 */
final readonly class SkillFactory
{
    public function __construct(
        private SkillRepositoryInterface $skills,
    ) {}

    public function create(string $code, string $labelFr, ?string $labelEn = null): string
    {
        $id = Uuid::v7()->toRfc4122();
        $this->skills->saveSkill(new Skill(SkillId::make($id), new Slug($code), new Label($labelFr), new Label($labelEn ?? $labelFr), new \DateTimeImmutable()));

        return $id;
    }
}
