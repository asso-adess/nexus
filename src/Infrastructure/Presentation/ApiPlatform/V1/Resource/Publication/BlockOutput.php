<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\BlockView;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media\MediaOutput;

final readonly class BlockOutput
{
    public function __construct(
        public string $type,
        public ?string $text,
        public ?int $level,
        public ?string $caption,
        public ?string $author,
        public ?string $url,
        public ?string $embedUrl,
        public ?string $mediaId,
        public ?MediaOutput $image,
    ) {}

    public static function fromReadModel(BlockView $block): self
    {
        return new self($block->type, $block->text, $block->level, $block->caption, $block->author, $block->url, $block->embedUrl, $block->mediaId, null === $block->image ? null : MediaOutput::fromReadModel($block->image));
    }
}
