<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

use Symfony\Component\Validator\Constraints as Assert;

final class ReviewAccountInput
{
    #[Assert\Choice(choices: ['validate', 'reject', 'suspend', 'reinstate'])]
    public string $transition = '';
}
