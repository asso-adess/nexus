<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme;

use Symfony\Component\Validator\Constraints as Assert;

class UpdateThemeInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $labelFr = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $labelEn = '';

    /** Keywords separated by commas or spaces. */
    #[Assert\Length(max: 1200)]
    public string $keywords = '';
}
