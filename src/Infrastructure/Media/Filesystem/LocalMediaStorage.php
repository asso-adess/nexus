<?php

declare(strict_types=1);

namespace App\Infrastructure\Media\Filesystem;

use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\Port\Media\MediaStorageInterface;
use App\Domain\ValueObject\Media\ImageFacts;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Uid\Uuid;

/**
 * Media files on the local disk, outside the public directory (`var/media/<year>/<month>/<uuid>.<ext>`):
 * the web server never serves them directly, the application does after checking who asks.
 * Swap for object storage behind the same port.
 */
final readonly class LocalMediaStorage implements MediaStorageInterface
{
    /** The keys this storage generates; anything else ("..", absolute paths) is refused. */
    private const string KEY = '#^\d{4}/\d{2}/[0-9a-f-]{36}\.[a-z0-9]+$#';

    public function __construct(
        #[Autowire('%env(resolve:MEDIA_DIRECTORY)%')]
        private string $directory,
        #[Autowire('%env(MEDIA_BASE_URL)%')]
        private string $baseUrl,
        private Filesystem $filesystem = new Filesystem(),
    ) {}

    public function inspect(string $contents): ?ImageFacts
    {
        $mimeType = new \finfo(\FILEINFO_MIME_TYPE)->buffer($contents);
        $size = @getimagesizefromstring($contents);
        if (false === $mimeType || false === $size) {
            return null;
        }

        return new ImageFacts($mimeType, $size[0], $size[1]);
    }

    public function store(string $contents, string $extension): string
    {
        $key = \sprintf('%s/%s.%s', date('Y/m'), Uuid::v7()->toRfc4122(), preg_replace('/[^a-z0-9]/', '', strtolower($extension)));
        $this->filesystem->dumpFile($this->directory.'/'.$key, $contents);

        return $key;
    }

    public function url(string $key): string
    {
        return rtrim($this->baseUrl, '/').'/'.$key;
    }

    public function read(string $key): string
    {
        $path = $this->directory.'/'.$key;
        if (!preg_match(self::KEY, $key) || !is_file($path)) {
            throw MediaNotFoundException::withId($key);
        }
        $contents = file_get_contents($path);
        if (false === $contents) {
            throw MediaNotFoundException::withId($key);
        }

        return $contents;
    }
}
