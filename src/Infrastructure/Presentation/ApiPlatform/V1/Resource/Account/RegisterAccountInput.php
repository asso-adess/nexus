<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

use Symfony\Component\Validator\Constraints as Assert;

final class RegisterAccountInput
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    public string $displayName = '';

    #[Assert\NotBlank]
    #[Assert\Length(min: 12, max: 4096)]
    public string $password = '';

    #[Assert\Choice(choices: ['fr', 'en'])]
    public string $preferredLanguage = 'fr';
}
