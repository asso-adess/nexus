<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateProjectInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $name = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $description = '';

    /** @var list<string> */
    #[Assert\All(constraints: [new Assert\Type('string')])]
    public array $requiredSkills = [];
}
