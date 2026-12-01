<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Structure;

use App\Domain\Entity\Structure;

final readonly class StructureDetails
{
    /**
     * @param list<string> $languages
     */
    public function __construct(
        public string $id,
        public string $code,
        public string $name,
        public string $type,
        public ?string $country,
        public ?string $parentId,
        public array $languages,
        public string $defaultLanguage,
    ) {}

    public static function fromStructure(Structure $structure): self
    {
        return new self(
            $structure->id()->value(),
            $structure->code()->value(),
            $structure->name()->value(),
            $structure->type()->value,
            $structure->country()?->value(),
            $structure->parentId()?->value(),
            $structure->languages()->codes(),
            $structure->languages()->default()->value(),
        );
    }
}
