<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Project\ProjectId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An activity organised by a structure, with the skills it looks for.
 * A project belongs to one structure and is only visible to its members.
 */
final class Project
{
    public function __construct(
        private ProjectId $id,
        private StructureId $structureId,
        private Label $name,
        private Text $description,
        private SlugList $requiredSkills,
        private AccountId $createdBy,
        private \DateTimeImmutable $createdAt,
    ) {}

    public function id(): ProjectId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function name(): Label
    {
        return $this->name;
    }

    public function description(): Text
    {
        return $this->description;
    }

    public function requiredSkills(): SlugList
    {
        return $this->requiredSkills;
    }

    public function createdBy(): AccountId
    {
        return $this->createdBy;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
