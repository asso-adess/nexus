<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Blog\InvalidBlogCategoryException;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LocalizedLabels;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A category of a structure's blog ("Prévention", "Premiers secours"...), named in the languages of
 * the structure and addressed by a slug unique in the structure.
 */
final class BlogCategory
{
    private function __construct(
        private BlogCategoryId $id,
        private StructureId $structureId,
        private Slug $slug,
        private LocalizedLabels $names,
        private \DateTimeImmutable $createdAt,
    ) {}

    /**
     * @throws InvalidBlogCategoryException when a name is in a language the structure does not publish in
     */
    public static function create(BlogCategoryId $id, Structure $structure, Slug $slug, LocalizedLabels $names, \DateTimeImmutable $now): self
    {
        foreach ($names->languages() as $language) {
            if (!\in_array($language, $structure->languages()->codes(), true)) {
                throw InvalidBlogCategoryException::languageNotOffered($language);
            }
        }

        return new self($id, $structure->id(), $slug, $names, $now);
    }

    public function belongsTo(StructureId $structureId): bool
    {
        return $this->structureId->equals($structureId);
    }

    public function nameIn(LanguageCode $language): string
    {
        return $this->names->in($language);
    }

    public function id(): BlogCategoryId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function slug(): Slug
    {
        return $this->slug;
    }

    public function names(): LocalizedLabels
    {
        return $this->names;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
