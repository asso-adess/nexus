<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

final readonly class PublicationBoard
{
    /**
     * @param list<string>             $languages    languages the structure publishes in
     * @param list<PublicationDetails> $publications
     */
    public function __construct(
        public string $structureId,
        public string $structureCode,
        public bool $canPublish,
        public array $languages,
        public array $publications,
    ) {}
}
