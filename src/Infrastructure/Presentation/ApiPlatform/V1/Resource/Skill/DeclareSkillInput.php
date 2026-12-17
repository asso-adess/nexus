<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill;

use Symfony\Component\Validator\Constraints as Assert;

final class DeclareSkillInput
{
    #[Assert\NotBlank]
    public string $skillCode = '';

    #[Assert\Choice(choices: ['beginner', 'intermediate', 'expert'])]
    public string $level = 'beginner';
}
