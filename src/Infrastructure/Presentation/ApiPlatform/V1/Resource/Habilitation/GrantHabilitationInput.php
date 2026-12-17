<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Habilitation;

use Symfony\Component\Validator\Constraints as Assert;

final class GrantHabilitationInput
{
    /** The account id or its email address. */
    #[Assert\NotBlank]
    public string $account = '';

    #[Assert\Choice(choices: ['member', 'coordinator', 'admin'])]
    public string $role = 'member';
}
