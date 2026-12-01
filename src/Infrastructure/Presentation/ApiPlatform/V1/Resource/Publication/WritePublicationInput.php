<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use Symfony\Component\Validator\Constraints as Assert;

final class WritePublicationInput
{
    #[Assert\NotBlank]
    #[Assert\Regex('/^[a-z]{2}$/')]
    public string $language = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 160)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 10000)]
    public string $body = '';
}
