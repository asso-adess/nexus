<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity;

use Symfony\Component\Validator\Constraints as Assert;

final class AddActivityEntryInput
{
    #[Assert\NotBlank]
    #[Assert\Date]
    public string $day = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\Range(min: 1, max: 1440)]
    public ?int $minutes = null;
}
