<?php

declare(strict_types=1);

namespace App\Application\Service\Publication;

use App\Domain\Entity\Publication;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\ReadModel\Publication\BlogCategoryView;
use App\Domain\ReadModel\Publication\PublicationDetails;

/**
 * Read models of publications (ADR 0012), with the name of their author and of their category.
 */
final readonly class PublicationViews
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private BlogCategoryRepositoryInterface $categories,
    ) {}

    public function one(Publication $publication): PublicationDetails
    {
        try {
            $author = $this->accounts->get($publication->authorId())->displayName()->value();
        } catch (AccountNotFoundException) {
            $author = '';
        }
        $category = null;
        if (null !== $publication->categoryId()) {
            try {
                $category = BlogCategoryView::of($this->categories->get($publication->categoryId()), $publication->language());
            } catch (BlogCategoryNotFoundException) {
            }
        }

        return PublicationDetails::of($publication, $author, $category);
    }

    /**
     * @param list<Publication> $publications
     *
     * @return list<PublicationDetails>
     */
    public function many(array $publications): array
    {
        return array_map($this->one(...), $publications);
    }
}
