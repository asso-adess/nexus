<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Publication;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Shared\Slug;

/**
 * Narrows the published articles of a site: by category, tag or author, and by searched words
 * (all when empty).
 */
final readonly class PublicationFilter
{
    public function __construct(
        public ?BlogCategoryId $categoryId = null,
        public ?Slug $tag = null,
        public ?AccountId $authorId = null,
        public ?SearchQuery $query = null,
    ) {}

    public function searching(?SearchQuery $query): self
    {
        return new self($this->categoryId, $this->tag, $this->authorId, $query);
    }

    public static function none(): self
    {
        return new self();
    }
}
