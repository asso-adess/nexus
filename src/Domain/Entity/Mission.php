<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Project\ProjectId;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A task of a project, due on a given day, possibly requiring a skill of the referential.
 */
final class Mission
{
    public function __construct(
        private MissionId $id,
        private ProjectId $projectId,
        private StructureId $structureId,
        private Label $title,
        private Text $description,
        private Day $dueOn,
        private ?Slug $requiredSkill,
        private AccountId $publishedBy,
        private \DateTimeImmutable $publishedAt,
    ) {}

    public function id(): MissionId
    {
        return $this->id;
    }

    public function projectId(): ProjectId
    {
        return $this->projectId;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function description(): Text
    {
        return $this->description;
    }

    public function dueOn(): Day
    {
        return $this->dueOn;
    }

    public function requiredSkill(): ?Slug
    {
        return $this->requiredSkill;
    }

    public function publishedBy(): AccountId
    {
        return $this->publishedBy;
    }

    public function publishedAt(): \DateTimeImmutable
    {
        return $this->publishedAt;
    }
}
