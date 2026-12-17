<?php

declare(strict_types=1);

namespace App\Application\UseCase\Theme\CreateTheme;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class CreateThemeRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $code,
        public string $labelFr,
        public string $labelEn,
        public string $keywords,
    ) {}
}
