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

    /**
     * Plain text, paragraphs separated by blank lines; ignored when blocks are given.
     */
    #[Assert\Length(max: 10000)]
    public string $body = '';

    /**
     * Content blocks: {"type": "paragraph|heading|image|quote|video", "text", "level", "mediaId", "caption", "url", "author"}.
     *
     * @var list<array<string, mixed>>|null
     */
    #[Assert\Count(max: 100)]
    public ?array $blocks = null;

    #[Assert\Length(max: 300)]
    public ?string $excerpt = null;

    public ?string $coverId = null;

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
