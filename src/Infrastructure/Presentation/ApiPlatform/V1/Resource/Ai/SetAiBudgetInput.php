<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai;

use Symfony\Component\Validator\Constraints as Assert;

final class SetAiBudgetInput
{
    #[Assert\Range(min: 0, max: 100000000)]
    public int $monthlyUnits = 0;
}
