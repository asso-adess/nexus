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

    #[Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')]
    public ?string $slug = null;

    #[Assert\Length(max: 70)]
    public ?string $metaTitle = null;

    #[Assert\Length(max: 160)]
    public ?string $metaDescription = null;
}
