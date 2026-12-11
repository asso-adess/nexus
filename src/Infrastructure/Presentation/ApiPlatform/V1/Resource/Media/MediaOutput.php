<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media;

use App\Domain\ReadModel\Media\MediaView;

final readonly class MediaOutput
{
    public function __construct(
        public string $id,
        public string $url,
        public string $alt,
        public string $fileName,
        public string $type,
        public int $width,
        public int $height,
    ) {}

    public static function fromReadModel(MediaView $media): self
    {
        return new self($media->id, $media->url, $media->alt, $media->fileName, $media->type, $media->width, $media->height);
    }
}
