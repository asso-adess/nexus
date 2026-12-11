<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use Symfony\Component\Validator\Constraints as Assert;

final class PlanExerciseInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $scenario = '';

    #[Assert\NotBlank]
    #[Assert\Date]
    public string $scheduledOn = '';
}
