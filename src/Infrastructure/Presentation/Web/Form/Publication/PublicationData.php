<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Publication;

use App\Domain\ReadModel\Publication\PublicationDetails;
use Symfony\Component\Validator\Constraints as Assert;

final class PublicationData
{
    public static function of(PublicationDetails $publication): self
    {
        $data = new self();
        $data->language = $publication->language;
        $data->title = $publication->title;
        $data->body = $publication->body;
        $data->slug = $publication->slug;
        $data->metaTitle = $publication->metaTitle;
        $data->metaDescription = $publication->metaDescription;
        $data->categoryId = $publication->category?->id;
        $data->tags = implode(', ', $publication->tags);

        return $data;
    }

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

    public ?string $categoryId = null;

    /**
     * Tags separated by commas.
     */
    #[Assert\Regex('/^\s*([a-z0-9][a-z0-9-]{1,59}\s*(,\s*|$))*$/', message: 'publication.tags_invalid')]
    public ?string $tags = null;
}
