<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Publication;

use App\Domain\ReadModel\Publication\BlockView;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A content block in the article form; the use case validates it against the block rules.
 */
final class BlockData
{
    #[Assert\Choice(choices: ['paragraph', 'heading', 'image', 'quote', 'video'])]
    public string $type = 'paragraph';

    #[Assert\Length(max: 10000)]
    public ?string $text = null;

    #[Assert\Choice(choices: [2, 3])]
    public int $level = 2;

    public ?string $mediaId = null;

    #[Assert\Length(max: 300)]
    public ?string $caption = null;

    #[Assert\Length(max: 300)]
    public ?string $url = null;

    #[Assert\Length(max: 120)]
    public ?string $author = null;

    public static function of(BlockView $block): self
    {
        $data = new self();
        $data->type = $block->type;
        $data->text = $block->text;
        $data->level = $block->level ?? 2;
        $data->mediaId = $block->mediaId;
        $data->caption = $block->caption;
        $data->url = $block->url;
        $data->author = $block->author;

        return $data;
    }

    /**
     * A block left blank (the spare one offered at the end of the form) is ignored.
     */
    public function isBlank(): bool
    {
        return '' === trim($this->text ?? '') && '' === trim($this->mediaId ?? '') && '' === trim($this->url ?? '');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['type' => $this->type, 'text' => $this->text, 'level' => $this->level, 'mediaId' => $this->mediaId, 'caption' => $this->caption, 'url' => $this->url, 'author' => $this->author];
    }
}
