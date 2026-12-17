<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Mission;

use Symfony\Component\Validator\Constraints as Assert;

final class MissionData
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $description = '';

    #[Assert\NotBlank]
    public ?string $dueOn = null;

    public ?string $requiredSkill = null;
}
