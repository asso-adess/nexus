<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Activity;

use Symfony\Component\Validator\Constraints as Assert;

final class ActivityEntryData
{
    #[Assert\NotBlank]
    public ?string $day = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\Range(min: 1, max: 1440)]
    public ?int $minutes = null;
}
