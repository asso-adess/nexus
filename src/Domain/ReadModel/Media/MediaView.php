<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Media;

use App\Domain\Entity\Media;

final readonly class MediaView
{
    public function __construct(
        public string $id,
        public string $url,
        public string $alt,
        public string $fileName,
        public string $type,
        public int $width,
        public int $height,
        public \DateTimeImmutable $createdAt,
        public int $bytes = 0,
    ) {}

    public static function of(Media $media, string $url): self
    {
        return new self($media->id()->value(), $url, $media->alt()->value(), $media->fileName()->value(), $media->type()->value, $media->width(), $media->height(), $media->createdAt(), $media->bytes());
    }
}
