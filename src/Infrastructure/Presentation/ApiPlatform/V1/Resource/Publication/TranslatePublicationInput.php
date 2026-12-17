<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use Symfony\Component\Validator\Constraints as Assert;

final class TranslatePublicationInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 3)]
    public string $language = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 160)]
    public string $title = '';

    #[Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')]
    public ?string $slug = null;
}
