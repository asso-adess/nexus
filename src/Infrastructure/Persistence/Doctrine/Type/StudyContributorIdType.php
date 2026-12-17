<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Study\StudyContributorId;

/**
 * @extends AbstractIdentifierType<StudyContributorId>
 */
final class StudyContributorIdType extends AbstractIdentifierType
{
    protected function create(string $value): StudyContributorId
    {
        return StudyContributorId::make($value);
    }
}
