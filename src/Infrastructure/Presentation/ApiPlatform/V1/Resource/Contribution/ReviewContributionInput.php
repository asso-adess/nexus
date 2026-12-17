<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution;

use Symfony\Component\Validator\Constraints as Assert;

final class ReviewContributionInput
{
    #[Assert\Choice(choices: ['validate', 'reject'])]
    public string $decision = '';
}
