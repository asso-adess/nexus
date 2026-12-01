<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Exercise\ExerciseId;

/**
 * @extends AbstractIdentifierType<ExerciseId>
 */
final class ExerciseIdType extends AbstractIdentifierType
{
    protected function create(string $value): ExerciseId
    {
        return ExerciseId::make($value);
    }
}
