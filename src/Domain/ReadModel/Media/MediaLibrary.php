<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Media;

final readonly class MediaLibrary
{
    /**
     * @param list<MediaView> $media the most recent first
     */
    public function __construct(
        public string $structureId,
        public string $structureCode,
        public array $media,
    ) {}
}
