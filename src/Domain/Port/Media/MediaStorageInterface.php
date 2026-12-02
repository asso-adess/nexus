<?php

declare(strict_types=1);

namespace App\Domain\Port\Media;

use App\Domain\ValueObject\Media\ImageFacts;

/**
 * Where the files of the media libraries are kept, and how they are served.
 */
interface MediaStorageInterface
{
    /**
     * The real type and size of the contents, null when they are not an image.
     */
    public function inspect(string $contents): ?ImageFacts;

    /**
     * Stores the contents and returns the key to find them again.
     */
    public function store(string $contents, string $extension): string;

    /**
     * Public address of a stored file.
     */
    public function url(string $key): string;
}
