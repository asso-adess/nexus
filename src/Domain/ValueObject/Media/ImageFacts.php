<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Media;

/**
 * What a file turns out to be once inspected: its real type and its size in pixels.
 */
final readonly class ImageFacts
{
    public function __construct(
        public string $mimeType,
        public int $width,
        public int $height,
    ) {}
}
