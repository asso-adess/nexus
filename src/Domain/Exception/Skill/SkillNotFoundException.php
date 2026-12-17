<?php

declare(strict_types=1);

namespace App\Domain\Exception\Skill;

use App\Domain\Exception\NotFoundException;

final class SkillNotFoundException extends NotFoundException
{
    public static function withCode(string $code): self
    {
        return new self(\sprintf('Skill "%s" not found.', $code));
    }

    public static function memberSkill(string $id): self
    {
        return new self(\sprintf('Declared skill "%s" not found.', $id));
    }
}
