<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai;

use Symfony\Component\Validator\Constraints as Assert;

final class DecideSuggestionInput
{
    #[Assert\Choice(choices: ['accept', 'reject'])]
    public string $decision = '';
}
