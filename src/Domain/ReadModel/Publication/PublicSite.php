<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

final readonly class PublicSite
{
    /**
     * @param list<string>             $languages    the other languages of the site
     * @param list<PublicationDetails> $publications published in $language
     */
    public function __construct(
        public string $structureCode,
        public string $structureName,
        public ?string $country,
        public string $language,
        public array $languages,
        public array $publications,
    ) {}
}
