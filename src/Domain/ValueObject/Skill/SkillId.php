<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Skill;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class SkillId implements IdentifierInterface
{
    use IdentifierTrait;
}
