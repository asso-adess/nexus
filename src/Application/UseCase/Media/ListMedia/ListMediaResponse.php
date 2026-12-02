<?php

declare(strict_types=1);

namespace App\Application\UseCase\Media\ListMedia;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Media\MediaLibrary;

final readonly class ListMediaResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MediaLibrary $readModel,
    ) {}
}
