<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Theme;

use App\Domain\Entity\Theme;

final readonly class ThemeDetails
{
    /**
     * @param list<string> $keywords
     */
    public function __construct(
        public string $id,
        public string $code,
        public string $labelFr,
        public string $labelEn,
        public array $keywords,
    ) {}

    public static function of(Theme $theme): self
    {
        return new self($theme->id()->value(), $theme->code()->value(), $theme->labelFr()->value(), $theme->labelEn()->value(), $theme->keywords()->values());
    }
}
