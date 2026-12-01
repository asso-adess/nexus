<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use Symfony\Component\Validator\Constraints as Assert;

final class CapitaliseLessonInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\Choice(choices: ['public', 'members', 'structure', 'restricted'])]
    public string $level = 'structure';
}
