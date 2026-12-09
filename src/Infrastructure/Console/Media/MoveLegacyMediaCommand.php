<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Media;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Moves the media files uploaded before LOT 01 step 2 from the public directory, where the web
 * server served them to anyone, to the media directory the application serves after an access
 * check. Their storage keys do not change. Run once per environment; running it again is harmless.
 */
#[AsCommand(name: 'app:media:move-legacy', description: 'Move media files out of the public directory (public/uploads/media) into MEDIA_DIRECTORY')]
final readonly class MoveLegacyMediaCommand
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/public/uploads/media')]
        private string $legacyDirectory,
        #[Autowire('%env(resolve:MEDIA_DIRECTORY)%')]
        private string $directory,
        private Filesystem $filesystem = new Filesystem(),
    ) {}

    public function __invoke(SymfonyStyle $io): int
    {
        if (!is_dir($this->legacyDirectory)) {
            $io->success('No media file left in the public directory.');

            return 0;
        }
        $moved = 0;
        /** @var \SplFileInfo $file */
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->legacyDirectory, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $target = $this->directory.substr($file->getPathname(), \strlen($this->legacyDirectory));
            if (!$this->filesystem->exists($target)) {
                $this->filesystem->copy($file->getPathname(), $target);
            }
            $this->filesystem->remove($file->getPathname());
            ++$moved;
        }
        $this->filesystem->remove($this->legacyDirectory);
        $io->success(\sprintf('%d media file(s) moved to %s; nothing is left in the public directory.', $moved, $this->directory));

        return 0;
    }
}
