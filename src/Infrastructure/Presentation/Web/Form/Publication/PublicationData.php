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
        $data->blocks = [...array_map(BlockData::of(...), $publication->blocks), new BlockData()];
        $data->excerpt = $publication->excerpt;
        $data->coverId = $publication->cover?->id;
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

    /**
     * The text of a new article, paragraphs separated by blank lines.
     */
    #[Assert\NotBlank(groups: ['writing'])]
    #[Assert\Length(max: 10000)]
    public string $body = '';

    /**
     * Blocks of an article being revised (the last one is left blank to add one without script).
     *
     * @var list<BlockData>
     */
    #[Assert\Valid]
    #[Assert\Count(max: 101)]
    public array $blocks = [];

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
     * Tags separated by commas.
     */
    #[Assert\Regex('/^\s*([a-z0-9][a-z0-9-]{1,59}\s*(,\s*|$))*$/', message: 'publication.tags_invalid')]
    public ?string $tags = null;

    /**
     * The blocks filled in, for the use case; null when the article is written as plain text.
     *
     * @return list<array<string, mixed>>|null
     */
    public function filledBlocks(): ?array
    {
        $blocks = array_values(array_map(static fn (BlockData $block): array => $block->toArray(), array_filter($this->blocks, static fn (BlockData $block): bool => !$block->isBlank())));

        return [] === $blocks ? null : $blocks;
    }
}
