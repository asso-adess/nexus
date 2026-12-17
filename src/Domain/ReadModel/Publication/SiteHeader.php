<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * What every page of a structure's public site shows: who publishes, where, in which language.
 */
final readonly class SiteHeader
{
    /**
     * @param list<string> $languages every language the site is published in
     */
    public function __construct(
        public string $structureCode,
        public string $structureName,
        public ?string $country,
        public string $language,
        public array $languages,
    ) {}
}
