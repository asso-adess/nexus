<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Contribution;

use Symfony\Component\Validator\Constraints as Assert;

final class ContributionData
{
    #[Assert\NotBlank]
    public ?string $mission = null;

    #[Assert\NotBlank]
    #[Assert\Range(min: 1, max: 1440)]
    public ?int $minutes = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 2000)]
    public string $description = '';
}
