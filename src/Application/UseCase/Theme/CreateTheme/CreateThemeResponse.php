<?php

declare(strict_types=1);

namespace App\Application\UseCase\Theme\CreateTheme;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Theme\ThemeDetails;

final readonly class CreateThemeResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ThemeDetails $readModel,
    ) {}
}
