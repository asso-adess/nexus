<?php

declare(strict_types=1);

namespace App\Application\UseCase\Media\UploadMedia;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Media\MediaView;

final readonly class UploadMediaResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MediaView $readModel,
    ) {}
}
