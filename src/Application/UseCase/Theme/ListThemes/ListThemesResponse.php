<?php

declare(strict_types=1);

namespace App\Application\UseCase\Theme\ListThemes;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Theme\ThemeDetails;

final readonly class ListThemesResponse implements UseCaseResponseInterface
{
    /**
     * @param list<ThemeDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
