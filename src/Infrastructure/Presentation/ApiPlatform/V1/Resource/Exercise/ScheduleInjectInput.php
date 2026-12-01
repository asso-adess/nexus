<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use Symfony\Component\Validator\Constraints as Assert;

final class ScheduleInjectInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 2000)]
    public string $message = '';

    #[Assert\Range(min: 0, max: 10080)]
    public int $offsetMinutes = 0;
}
