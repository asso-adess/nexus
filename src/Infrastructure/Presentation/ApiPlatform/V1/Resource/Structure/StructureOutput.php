<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Structure;

use App\Domain\ReadModel\Structure\StructureDetails;

final readonly class StructureOutput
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

    public static function fromReadModel(StructureDetails $structure): self
    {
        return new self($structure->id, $structure->code, $structure->name, $structure->type, $structure->country, $structure->parentId, $structure->languages, $structure->defaultLanguage);
    }
}
