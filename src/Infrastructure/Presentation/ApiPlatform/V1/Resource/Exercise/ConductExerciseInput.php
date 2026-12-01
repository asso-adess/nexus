<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use Symfony\Component\Validator\Constraints as Assert;

final class ConductExerciseInput
{
    #[Assert\Choice(choices: ['start', 'finish'])]
    public string $transition = '';
}
