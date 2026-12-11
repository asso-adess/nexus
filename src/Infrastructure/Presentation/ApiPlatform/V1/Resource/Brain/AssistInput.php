<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Brain;

use Symfony\Component\Validator\Constraints as Assert;

final class AssistInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 2000)]
    public string $need = '';

    #[Assert\Choice(choices: ['fr', 'en'])]
    public string $language = 'fr';
}
