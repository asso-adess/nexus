<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Study\StudyId;

/**
 * @extends AbstractIdentifierType<StudyId>
 */
final class StudyIdType extends AbstractIdentifierType
{
    protected function create(string $value): StudyId
    {
        return StudyId::make($value);
    }
}
