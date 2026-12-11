<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge;

use Symfony\Component\Validator\Constraints as Assert;

final class DecideArticleUseInput
{
    #[Assert\Choice(choices: ['authorise_diffusion', 'withdraw_diffusion', 'allow_ai', 'forbid_ai'])]
    public string $decision = '';
}
