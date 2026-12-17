<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Skill\SkillId;

/**
 * @extends AbstractIdentifierType<SkillId>
 */
final class SkillIdType extends AbstractIdentifierType
{
    protected function create(string $value): SkillId
    {
        return SkillId::make($value);
    }
}
