<?php

declare(strict_types=1);

namespace App\Infrastructure\Media\Filesystem;

use App\Domain\Port\Media\MediaStorageInterface;
use App\Domain\ValueObject\Media\ImageFacts;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Uid\Uuid;

/**
 * Media files on the local disk, under a public directory served by the web server
 * (`public/uploads/media/<year>/<month>/<uuid>.<ext>`). Swap for object storage behind the same port.
 */
final readonly class LocalMediaStorage implements MediaStorageInterface
{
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
}
