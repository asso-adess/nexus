<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership;

use Symfony\Component\Validator\Constraints as Assert;

final class DecideApplicationInput
{
    #[Assert\Choice(choices: ['accept', 'reject'])]
    public string $decision = '';
}
