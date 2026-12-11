<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Skill\SkillId;

/**
 * An entry of the master referential of skills, shared by the whole network,
 * with a label in French and in English.
 */
final class Skill
{
    public function __construct(
        private SkillId $id,
        private Slug $code,
        private Label $labelFr,
        private Label $labelEn,
        private \DateTimeImmutable $createdAt,
    ) {}

    public function label(string $language): Label
    {
        return 'en' === $language ? $this->labelEn : $this->labelFr;
    }

    public function id(): SkillId
    {
        return $this->id;
    }

    public function code(): Slug
    {
        return $this->code;
    }

    public function labelFr(): Label
    {
        return $this->labelFr;
    }

    public function labelEn(): Label
    {
        return $this->labelEn;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
