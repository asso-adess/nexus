<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Habilitation;

use Symfony\Component\Validator\Constraints as Assert;

final class GrantHabilitationData
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email = '';

    #[Assert\Choice(choices: ['member', 'coordinator', 'admin'])]
    public string $role = 'member';
}
