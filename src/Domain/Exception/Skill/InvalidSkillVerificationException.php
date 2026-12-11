<?php

declare(strict_types=1);

namespace App\Domain\Exception\Skill;

use App\Domain\Exception\InvalidDataException;

final class InvalidSkillVerificationException extends InvalidDataException
{
    public static function ownSkill(): self
    {
        return new self('A member cannot verify their own skill.');
    }

    public static function alreadyVerified(): self
    {
        return new self('This skill is already verified.');
    }
}
