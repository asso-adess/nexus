<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Publication;

use Symfony\Component\Validator\Constraints as Assert;

final class PublicationData
{
    #[Assert\NotBlank]
    public ?string $language = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 160)]
    public string $title = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 10000)]
    public string $body = '';
}
