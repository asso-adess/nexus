<?php

declare(strict_types=1);

namespace App\Application\UseCase\Media\GetMediaFile;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Media\MediaFile;

final readonly class GetMediaFileResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MediaFile $readModel,
    ) {}
}
