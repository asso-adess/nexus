<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Fixtures;

use App\Application\UseCase\Media\UploadMedia\UploadMediaRequest;
use App\Application\UseCase\Media\UploadMedia\UploadMediaUseCase;
use App\Domain\Exception\DomainException;

/**
 * Original illustrations of the demo blog (images/<name>.jpg, drawn for ADESS), added to a structure's media library.
 */
final readonly class DemoIllustrations
{
    public function __construct(private UploadMediaUseCase $uploadMedia) {}

    /**
     * @return string the id of the image in the media library
     *
     * @throws DomainException
     */
    public function add(string $coordinator, string $structure, string $name, string $alt): string
    {
        $bytes = file_get_contents(__DIR__.'/images/'.$name.'.jpg');
        if (false === $bytes) {
            throw new \RuntimeException(\sprintf('The demo illustration "%s" is missing.', $name));
        }

        return $this->uploadMedia->execute(new UploadMediaRequest($coordinator, $structure, $name.'.jpg', $bytes, $alt))->readModel->id;
    }
}
