<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\Entity\Publication;

/**
 * A translation of an article: its language, and where to read or revise it.
 */
final readonly class TranslationView
{
    public function __construct(
        public string $id,
        public string $language,
        public string $title,
        public string $slug,
        public string $status,
    ) {}

    public static function of(Publication $publication): self
    {
        return new self($publication->id()->value(), $publication->language()->value(), $publication->title()->value(), $publication->slug()->value(), $publication->status()->value);
    }
}
