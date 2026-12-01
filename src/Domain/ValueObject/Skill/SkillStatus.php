<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Skill;

/**
 * A declared skill is a statement of the member; a verified one was checked by a coordinator.
 */
enum SkillStatus: string
{
    case Declared = 'declared';
    case Verified = 'verified';
}
