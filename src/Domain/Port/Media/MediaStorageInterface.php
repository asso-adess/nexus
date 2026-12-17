<?php

declare(strict_types=1);

namespace App\Domain\Port\Media;

use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\ValueObject\Media\ImageFacts;

/**
 * Where the files of the media libraries are kept. They are not served directly: the application
 * checks who may see each file (a file shown by an online publication is public).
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
     * Address of a stored file. It goes through the application, which checks who may see it.
     */
    public function url(string $key): string;

    /**
     * The contents of a stored file.
     *
     * @throws MediaNotFoundException when nothing is stored under the key
     */
    public function read(string $key): string;
}
