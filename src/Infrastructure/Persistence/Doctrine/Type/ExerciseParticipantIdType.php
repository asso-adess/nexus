<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Exercise\ExerciseParticipantId;

/**
 * @extends AbstractIdentifierType<ExerciseParticipantId>
 */
final class ExerciseParticipantIdType extends AbstractIdentifierType
{
    protected function create(string $value): ExerciseParticipantId
    {
        return ExerciseParticipantId::make($value);
    }
}
