<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationStatus;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A news item of a structure's public site, written in one of its languages by a coordinator and
 * published by an administrator of the structure.
 */
final class Publication
{
    public const int MAX_TAGS = 10;

    private PublicationStatus $status = PublicationStatus::Draft;

    private ?AccountId $publishedBy = null;

    private ?\DateTimeImmutable $publishedAt = null;

    private ?Label $metaTitle = null;

    private ?Label $metaDescription = null;

    private ?BlogCategoryId $categoryId = null;

    private SlugList $tags;

    private function __construct(
        private PublicationId $id,
        private StructureId $structureId,
        private LanguageCode $language,
        private Label $title,
        private Slug $slug,
        private Text $body,
        private AccountId $authorId,
        private \DateTimeImmutable $createdAt,
    ) {
        $this->tags = SlugList::none();
    }

    /**
     * @throws InvalidPublicationException when the structure does not publish in this language
     */
    public static function write(PublicationId $id, Structure $structure, LanguageCode $language, Label $title, Slug $slug, Text $body, AccountId $authorId, \DateTimeImmutable $now): self
    {
        if (!$structure->speaks($language)) {
            throw InvalidPublicationException::languageNotOffered();
        }

        return new self($id, $structure->id(), $language, $title, $slug, $body, $authorId, $now);
    }

    /**
     * Files the article in a category of its structure's blog and tags it.
     *
     * @throws InvalidPublicationException
     */
    public function classify(?BlogCategory $category, SlugList $tags): void
    {
        if (null !== $category && !$category->belongsTo($this->structureId)) {
            throw InvalidPublicationException::categoryOfAnotherStructure();
        }
        if (\count($tags) > self::MAX_TAGS) {
            throw InvalidPublicationException::tooManyTags(self::MAX_TAGS);
        }
        $this->categoryId = $category?->id();
        $this->tags = $tags;
    }

    /**
     * Title and description shown by search engines and social networks; the title and the start
     * of the text are used when they are not given.
     */
    public function describeForSearchEngines(?Label $metaTitle, ?Label $metaDescription): void
    {
        $this->metaTitle = $metaTitle;
        $this->metaDescription = $metaDescription;
    }

    /**
     * @throws InvalidPublicationException
     */
    public function publish(AccountId $by, \DateTimeImmutable $now): void
    {
        if (PublicationStatus::Published === $this->status) {
            throw InvalidPublicationException::alreadyPublished();
        }
        $this->status = PublicationStatus::Published;
        $this->publishedBy = $by;
        $this->publishedAt = $now;
    }

    public function id(): PublicationId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function language(): LanguageCode
    {
        return $this->language;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function slug(): Slug
    {
        return $this->slug;
    }

    public function metaTitle(): ?Label
    {
        return $this->metaTitle;
    }

    public function metaDescription(): ?Label
    {
        return $this->metaDescription;
    }

    public function categoryId(): ?BlogCategoryId
    {
        return $this->categoryId;
    }

    public function tags(): SlugList
    {
        return $this->tags;
    }

    public function body(): Text
    {
        return $this->body;
    }

    public function authorId(): AccountId
    {
        return $this->authorId;
    }

    public function status(): PublicationStatus
    {
        return $this->status;
    }

    public function publishedBy(): ?AccountId
    {
        return $this->publishedBy;
    }

    public function publishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
