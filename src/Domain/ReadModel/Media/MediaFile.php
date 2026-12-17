<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Media;

/**
 * A file of a media library, as served: its contents, its type, and whether anyone may see it
 * (shown by an online publication) or only the coordinators of its structure.
 */
final readonly class MediaFile
{
    public function __construct(
        public string $contents,
        public string $mimeType,
        public bool $public,
    ) {}
}
