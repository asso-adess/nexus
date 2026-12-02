<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution;

use Symfony\Component\Validator\Constraints as Assert;

final class DeclareContributionInput
{
    #[Assert\Range(min: 1, max: 1440)]
    public int $minutes = 0;

    #[Assert\NotBlank]
    #[Assert\Length(max: 2000)]
    public string $description = '';
}
