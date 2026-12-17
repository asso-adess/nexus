<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme;

use App\Domain\ReadModel\Theme\ThemeDetails;

final readonly class ThemeOutput
{
    /**
     * @param list<string> $keywords
     */
    public function __construct(
        public string $code,
        public string $labelFr,
        public string $labelEn,
        public array $keywords,
    ) {}

    public static function fromReadModel(ThemeDetails $theme): self
    {
        return new self($theme->code, $theme->labelFr, $theme->labelEn, $theme->keywords);
    }
}
