<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Theme;

use Symfony\Component\Validator\Constraints as Assert;

final class ThemeData
{
    #[Assert\NotBlank]
    #[Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')]
    public string $code = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $labelFr = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $labelEn = '';

    #[Assert\Length(max: 1200)]
    public ?string $keywords = '';
}
