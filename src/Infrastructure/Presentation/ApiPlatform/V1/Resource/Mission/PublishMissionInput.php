<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission;

use Symfony\Component\Validator\Constraints as Assert;

final class PublishMissionInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 5000)]
    public string $description = '';

    #[Assert\NotBlank]
    #[Assert\Date]
    public string $dueOn = '';

    public ?string $requiredSkill = null;
}
