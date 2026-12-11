<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\PublicArticle;

final readonly class PublicArticleOutput
{
    /**
     * @param list<string>            $languages
     * @param list<PublicationOutput> $related
     * @param list<TranslationOutput> $translations the article online in the other languages of the site
     */
    public function __construct(
        public string $code,
        public string $name,
        public ?string $country,
        public string $language,
        public array $languages,
        public PublicationOutput $article,
        public array $related,
        public array $translations = [],
    ) {}

    public static function fromReadModel(PublicArticle $article): self
    {
        return new self($article->site->structureCode, $article->site->structureName, $article->site->country, $article->site->language, $article->site->languages, PublicationOutput::fromReadModel($article->article), array_map(PublicationOutput::fromReadModel(...), $article->related), array_map(TranslationOutput::fromReadModel(...), $article->translations));
    }
}
