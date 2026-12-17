<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Exercise;

/**
 * What a lesson of the after-action review (RETEX) says: what worked, or what to improve.
 */
enum LessonKind: string
{
    case Strength = 'strength';
    case Improvement = 'improvement';
}
