<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\NetworkBlog;

final readonly class NetworkBlogOutput
{
    /**
     * @param list<string>               $countries
     * @param list<string>               $languages
     * @param list<NetworkArticleOutput> $articles
     */
    public function __construct(
        public ?string $country,
        public ?string $language,
        public array $countries,
        public array $languages,
        public array $articles,
    ) {}

    public static function fromReadModel(NetworkBlog $blog): self
    {
        return new self($blog->country, $blog->language, $blog->countries, $blog->languages, array_map(NetworkArticleOutput::fromReadModel(...), $blog->articles));
    }
}
