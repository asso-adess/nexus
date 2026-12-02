<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateSkillInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 60)]
    public string $code = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $labelFr = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $labelEn = '';
}
