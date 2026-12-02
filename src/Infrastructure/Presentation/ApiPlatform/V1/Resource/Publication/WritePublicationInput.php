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

    #[Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')]
    public ?string $slug = null;

    #[Assert\Length(max: 70)]
    public ?string $metaTitle = null;

    #[Assert\Length(max: 160)]
    public ?string $metaDescription = null;

    public ?string $categoryId = null;

    /**
     * @var list<string>
     */
    #[Assert\Count(max: 10)]
    #[Assert\All([new Assert\Regex('/^[a-z0-9][a-z0-9-]{1,59}$/')])]
    public array $tags = [];
}
