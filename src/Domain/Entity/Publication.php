<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Media\MediaId;
use App\Domain\ValueObject\Publication\ContentBlocks;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationStatus;
use App\Domain\ValueObject\Publication\SearchQuery;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An article of a structure's public site (blog), written in one of its languages by a coordinator,
 * reviewed and published, scheduled or unpublished by an administrator of the structure through
 * the "publication" workflow.
 */
final class Publication
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    public const int MAX_TAGS = 10;

    private PublicationStatus $status = PublicationStatus::Draft;

    private ?AccountId $publishedBy = null;

    private ?\DateTimeImmutable $publishedAt = null;

    private ?Label $metaTitle = null;

    private ?Label $metaDescription = null;

    private ?BlogCategoryId $categoryId = null;

    private SlugList $tags;

    private \DateTimeImmutable $updatedAt;

    private ?MediaId $coverId = null;

    private ?Text $excerpt = null;

    /**
     * Shared by an article and its translations: the identifier of the original article.
     */
    private PublicationId $translationKey;

    /**
     * Title, excerpt and content as they are searched (see SearchQuery::normalize()).
     */
    private string $searchText = '';

    private function __construct(
        private PublicationId $id,
        private StructureId $structureId,
        private LanguageCode $language,
        private Label $title,
        private Slug $slug,
        private ContentBlocks $content,
        private AccountId $authorId,
        private \DateTimeImmutable $createdAt,
    ) {
        $this->tags = SlugList::none();
        $this->updatedAt = $createdAt;
        $this->translationKey = $id;
        $this->index();
    }

    /**
     * @throws InvalidPublicationException when the structure does not publish in this language
     */
    public static function write(PublicationId $id, Structure $structure, LanguageCode $language, Label $title, Slug $slug, ContentBlocks $content, AccountId $authorId, \DateTimeImmutable $now): self
    {
        if (!$structure->speaks($language)) {
            throw InvalidPublicationException::languageNotOffered();
        }

        return new self($id, $structure->id(), $language, $title, $slug, $content, $authorId, $now);
    }

    /**
     * A translation of the article in another language of its structure: a draft starting from
     * its content, category, tags, cover and excerpt, to be translated and then published.
     *
     * @throws InvalidPublicationException when the language is the source's or not offered
     */
    public static function translate(PublicationId $id, self $source, Structure $structure, LanguageCode $language, Label $title, Slug $slug, AccountId $translatorId, \DateTimeImmutable $now): self
    {
        if (!$structure->id()->equals($source->structureId)) {
            throw new \LogicException('A translation belongs to the structure of its source.');
        }
        if ($language->equals($source->language)) {
            throw InvalidPublicationException::sameLanguage();
        }
        $translation = self::write($id, $structure, $language, $title, $slug, $source->content, $translatorId, $now);
        $translation->translationKey = $source->translationKey;
        $translation->categoryId = $source->categoryId;
        $translation->tags = $source->tags;
        $translation->coverId = $source->coverId;
        $translation->excerpt = $source->excerpt;
        $translation->index();

        return $translation;
    }

    public function translationKey(): PublicationId
    {
        return $this->translationKey;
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
     * New title, content and address of the article (a revision is kept by the use case).
     */
    public function revise(Label $title, Slug $slug, ContentBlocks $content, \DateTimeImmutable $now): void
    {
        $this->title = $title;
        $this->slug = $slug;
        $this->content = $content;
        $this->updatedAt = $now;
        $this->index();
    }

    /**
     * Cover image (of the structure's media library) and short introduction shown in lists; the
     * start of the content is shown when there is no introduction.
     */
    public function present(?MediaId $coverId, ?Text $excerpt): void
    {
        $this->coverId = $coverId;
        $this->excerpt = $excerpt;
        $this->index();
    }

    public function searchText(): string
    {
        return $this->searchText;
    }

    private function index(): void
    {
        $this->searchText = SearchQuery::normalize(implode(' ', [$this->title->value(), $this->excerpt?->value() ?? '', $this->content->plainText()]));
    }

    /**
     * Before the "publish" transition: who publishes, and since when the article is online (now,
     * its scheduled date once reached, or its first publication date when it is put back online).
     */
    public function recordPublication(AccountId $by, \DateTimeImmutable $now): void
    {
        $this->publishedBy = $by;
        if (null === $this->publishedAt || (PublicationStatus::Scheduled === $this->status && $this->publishedAt > $now)) {
            $this->publishedAt = $now;
        }
        $this->updatedAt = $now;
    }

    /**
     * Before the "schedule" transition: the article goes online by itself at this date.
     *
     * @throws InvalidPublicationException when the date is not in the future
     */
    public function recordSchedule(AccountId $by, \DateTimeImmutable $at, \DateTimeImmutable $now): void
    {
        if ($at <= $now) {
            throw InvalidPublicationException::scheduledInThePast();
        }
        $this->publishedBy = $by;
        $this->publishedAt = $at;
        $this->updatedAt = $now;
    }

    /**
     * Before the "unschedule" transition: back to a draft without publication date.
     */
    public function recordUnschedule(\DateTimeImmutable $now): void
    {
        $this->publishedBy = null;
        $this->publishedAt = null;
        $this->updatedAt = $now;
    }

    public function touch(\DateTimeImmutable $now): void
    {
        $this->updatedAt = $now;
    }

    /**
     * Whether visitors can read it: published, or scheduled and its date reached.
     */
    public function isOnline(\DateTimeImmutable $now): bool
    {
        return PublicationStatus::Published === $this->status
            || (PublicationStatus::Scheduled === $this->status && null !== $this->publishedAt && $this->publishedAt <= $now);
    }

    /**
     * Marking store of the "publication" workflow.
     */
    public function getStatus(): PublicationStatus
    {
        return $this->status;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function setStatus(PublicationStatus $status, array $context = []): void
    {
        $this->status = $status;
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

    public function content(): ContentBlocks
    {
        return $this->content;
    }

    public function coverId(): ?MediaId
    {
        return $this->coverId;
    }

    public function excerpt(): ?Text
    {
        return $this->excerpt;
    }

    /**
     * Media of the library the article shows (cover and images of its content).
     *
     * @return list<MediaId>
     */
    public function mediaIds(): array
    {
        return null === $this->coverId ? $this->content->mediaIds() : [$this->coverId, ...$this->content->mediaIds()];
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

    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
