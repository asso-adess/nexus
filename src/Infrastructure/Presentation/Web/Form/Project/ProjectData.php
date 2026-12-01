<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Project;

use Symfony\Component\Validator\Constraints as Assert;

final class ProjectData
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $name = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $description = '';

    /** @var list<string> */
    public array $requiredSkills = [];
}
