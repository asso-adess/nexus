<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\TranslationView;

final readonly class TranslationOutput
{
    public function __construct(
        public string $id,
        public string $language,
        public string $title,
        public string $slug,
        public string $status,
    ) {}

    public static function fromReadModel(TranslationView $translation): self
    {
        return new self($translation->id, $translation->language, $translation->title, $translation->slug, $translation->status);
    }
}
