<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Exercise\LessonId;

/**
 * @extends AbstractIdentifierType<LessonId>
 */
final class LessonIdType extends AbstractIdentifierType
{
    protected function create(string $value): LessonId
    {
        return LessonId::make($value);
    }
}
