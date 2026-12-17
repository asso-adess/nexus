<?php

declare(strict_types=1);

namespace App\Domain\Exception\Skill;

use App\Domain\Exception\AlreadyExistException;

final class SkillAlreadyExistsException extends AlreadyExistException
{
    public static function withCode(string $code): self
    {
        return new self(\sprintf('The skill "%s" already exists.', $code));
    }
}
