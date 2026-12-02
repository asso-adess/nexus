<?php

declare(strict_types=1);

namespace App\Application\UseCase\Media\UploadMedia;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class UploadMediaRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $fileName,
        public string $contents,
        public string $alt,
    ) {}
}
