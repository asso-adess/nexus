<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Skill\MemberSkillId;

/**
 * @extends AbstractIdentifierType<MemberSkillId>
 */
final class MemberSkillIdType extends AbstractIdentifierType
{
    protected function create(string $value): MemberSkillId
    {
        return MemberSkillId::make($value);
    }
}
