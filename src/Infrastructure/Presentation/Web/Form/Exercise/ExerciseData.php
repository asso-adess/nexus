<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Exercise;

use Symfony\Component\Validator\Constraints as Assert;

final class ExerciseData
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $scenario = '';

    #[Assert\NotBlank]
    public ?string $scheduledOn = null;
}
