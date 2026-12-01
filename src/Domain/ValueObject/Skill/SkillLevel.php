<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Skill;

enum SkillLevel: string
{
    case Beginner = 'beginner';
    case Intermediate = 'intermediate';
    case Expert = 'expert';
}
