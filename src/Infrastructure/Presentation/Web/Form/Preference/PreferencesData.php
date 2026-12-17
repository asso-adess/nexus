<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Preference;

use Symfony\Component\Validator\Constraints as Assert;

final class PreferencesData
{
    public string $digestFrequency = 'weekly';

    #[Assert\Range(min: 0, max: 23)]
    public ?int $quietFrom = null;

    #[Assert\Range(min: 0, max: 23)]
    public ?int $quietUntil = null;

    public string $availability = 'available';
}
