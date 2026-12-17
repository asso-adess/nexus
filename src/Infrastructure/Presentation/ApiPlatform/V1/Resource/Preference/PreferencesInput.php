<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Preference;

use Symfony\Component\Validator\Constraints as Assert;

final class PreferencesInput
{
    #[Assert\Choice(choices: ['never', 'daily', 'weekly'])]
    public string $digestFrequency = 'weekly';

    #[Assert\Range(min: 0, max: 23)]
    public ?int $quietFrom = null;

    #[Assert\Range(min: 0, max: 23)]
    public ?int $quietUntil = null;

    #[Assert\Choice(choices: ['available', 'limited', 'unavailable'])]
    public string $availability = 'available';
}
