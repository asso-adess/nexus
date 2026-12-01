<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Structure\InvalidStructureHierarchyException;
use App\Domain\ValueObject\Shared\CountryCode;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Structure\StructureType;

/**
 * A structure of the ADESS network: ADESS International, or a legally
 * autonomous national association attached to it. Each one has its own
 * perimeter (members, data, website) and its own languages.
 */
final class Structure
{
    private function __construct(
        private StructureId $id,
        private StructureCode $code,
        private Label $name,
        private StructureType $type,
        private ?CountryCode $country,
        private ?StructureId $parentId,
        private LanguageList $languages,
        private \DateTimeImmutable $createdAt,
    ) {}

    /**
     * @throws InvalidStructureHierarchyException
     */
    public static function international(StructureId $id, StructureCode $code, Label $name, LanguageList $languages, \DateTimeImmutable $now): self
    {
        return new self($id, $code, $name, StructureType::International, null, null, $languages, $now);
    }

    /**
     * @throws InvalidStructureHierarchyException when the parent is not the international structure
     */
    public static function national(StructureId $id, StructureCode $code, Label $name, CountryCode $country, self $parent, LanguageList $languages, \DateTimeImmutable $now): self
    {
        if (StructureType::International !== $parent->type) {
            throw InvalidStructureHierarchyException::nationalNeedsInternationalParent();
        }

        return new self($id, $code, $name, StructureType::National, $country, $parent->id, $languages, $now);
    }

    public function speaks(LanguageCode $language): bool
    {
        return $this->languages->contains($language);
    }

    public function isInternational(): bool
    {
        return StructureType::International === $this->type;
    }

    public function id(): StructureId
    {
        return $this->id;
    }

    public function code(): StructureCode
    {
        return $this->code;
    }

    public function name(): Label
    {
        return $this->name;
    }

    public function type(): StructureType
    {
        return $this->type;
    }

    public function country(): ?CountryCode
    {
        return $this->country;
    }

    public function parentId(): ?StructureId
    {
        return $this->parentId;
    }

    public function languages(): LanguageList
    {
        return $this->languages;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
