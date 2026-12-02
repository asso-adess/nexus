<?php

declare(strict_types=1);

namespace App\Application\Service\Publication;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Publication;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Who may act on the publications of a structure's site (ADR 0012): its coordinators see and write
 * them, others do not see them exist. Also gives each article a free address (slug) on its site.
 */
final readonly class PublicationAccess
{
    public function __construct(
        private PublicationRepositoryInterface $publications,
        private BlogCategoryRepositoryInterface $categories,
        private AccessControl $accessControl,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * A publication of a structure the actor coordinates.
     *
     * @throws PublicationNotFoundException
     */
    public function load(Account $actor, string $publicationId): Publication
    {
        try {
            $publication = $this->publications->get(PublicationId::make($publicationId, $this->idValidator));
        } catch (InvalidValueException) {
            throw PublicationNotFoundException::withId($publicationId);
        }
        if (!$this->accessControl->has($actor, $publication->structureId(), HabilitationRole::Coordinator)) {
            throw PublicationNotFoundException::withId($publicationId);
        }

        return $publication;
    }

    /**
     * A category of the structure's blog, none when no identifier is given; another structure's
     * category is not found.
     *
     * @throws BlogCategoryNotFoundException
     */
    public function category(StructureId $structureId, ?string $categoryId): ?BlogCategory
    {
        if (null === $categoryId || '' === trim($categoryId)) {
            return null;
        }
        try {
            $category = $this->categories->get(BlogCategoryId::make($categoryId, $this->idValidator));
        } catch (InvalidValueException) {
            throw BlogCategoryNotFoundException::withId($categoryId);
        }
        if (!$category->belongsTo($structureId)) {
            throw BlogCategoryNotFoundException::withId($categoryId);
        }

        return $category;
    }

    /**
     * The requested slug when it is free, or one derived from the title ("title", "title-2"...).
     *
     * @throws InvalidValueException                when the requested slug is malformed
     * @throws PublicationSlugAlreadyUsedException when the requested slug is taken
     */
    public function freeSlug(StructureId $structureId, LanguageCode $language, Label $title, ?string $requested, ?PublicationId $except = null): Slug
    {
        if (null !== $requested && '' !== trim($requested)) {
            $slug = new Slug($requested);
            if ($this->publications->slugTaken($structureId, $language, $slug, $except)) {
                throw PublicationSlugAlreadyUsedException::create($slug->value());
            }

            return $slug;
        }
        $base = Slug::fromText($title->value());
        $slug = $base;
        for ($number = 2; $this->publications->slugTaken($structureId, $language, $slug, $except); ++$number) {
            $slug = $base->withSuffix($number);
        }

        return $slug;
    }

    /**
     * @throws InvalidValueException
     */
    public static function optionalLabel(?string $value, int $maxLength): ?Label
    {
        return null === $value || '' === trim($value) ? null : new Label($value, $maxLength);
    }
}
