<?php

declare(strict_types=1);

namespace App\Application\Service\Publication;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Media;
use App\Domain\Entity\Publication;
use App\Domain\Entity\PublicationRevision;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\MediaRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\PublicationRevisionRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Media\MediaId;
use App\Domain\ValueObject\Publication\ContentBlocks;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationRevisionId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Who may act on the publications of a structure's site (ADR 0012): its coordinators see, write and
 * submit them, others do not see them exist; its administrators publish, schedule, unpublish them
 * or send them back. Also gives each article a free address (slug) and keeps its revisions.
 */
final readonly class PublicationAccess
{
    public const string WORKFLOW = 'publication';

    /**
     * Transitions any coordinator may apply; the others need an administrator of the structure.
     */
    private const array COORDINATOR_TRANSITIONS = ['submit'];

    public function __construct(
        private PublicationRepositoryInterface $publications,
        private BlogCategoryRepositoryInterface $categories,
        private PublicationRevisionRepositoryInterface $revisions,
        private MediaRepositoryInterface $media,
        private AccessControl $accessControl,
        private WorkflowEngineInterface $workflow,
        private IdGeneratorInterface $idGenerator,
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
     * The role a transition needs.
     */
    public static function roleFor(string $transition): HabilitationRole
    {
        return \in_array($transition, self::COORDINATOR_TRANSITIONS, true) ? HabilitationRole::Coordinator : HabilitationRole::Admin;
    }

    /**
     * Transitions the actor may apply to the publication now.
     *
     * @return list<string>
     */
    public function transitionsFor(Account $actor, Publication $publication): array
    {
        $isAdmin = $this->accessControl->has($actor, $publication->structureId(), HabilitationRole::Admin);

        return array_values(array_filter(
            $this->workflow->enabledTransitions(self::WORKFLOW, $publication),
            static fn (string $transition): bool => $isAdmin || HabilitationRole::Coordinator === self::roleFor($transition),
        ));
    }

    /**
     * Keeps the current title and text of the publication as its next revision.
     */
    public function keepRevision(Publication $publication, Account $editor, \DateTimeImmutable $now): void
    {
        try {
            $id = PublicationRevisionId::make($this->idGenerator->generate());
        } catch (InvalidValueException $exception) {
            throw new \LogicException('A generated identifier is always valid.', 0, $exception);
        }
        $this->revisions->save(PublicationRevision::of(
            $id,
            $publication,
            $this->revisions->lastNumber($publication->id()) + 1,
            $editor->id(),
            $now,
        ));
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
     * An image of the structure's media library, none when no identifier is given; another
     * structure's image is not found.
     *
     * @throws MediaNotFoundException
     */
    public function media(StructureId $structureId, ?string $mediaId): ?Media
    {
        if (null === $mediaId || '' === trim($mediaId)) {
            return null;
        }
        try {
            $media = $this->media->get(MediaId::make($mediaId, $this->idValidator));
        } catch (InvalidValueException) {
            throw MediaNotFoundException::withId($mediaId);
        }
        if (!$media->belongsTo($structureId)) {
            throw MediaNotFoundException::withId($mediaId);
        }

        return $media;
    }

    /**
     * The content of an article: its blocks when given, else the plain text split in paragraphs;
     * every image must come from the structure's media library.
     *
     * @param list<array<string, mixed>>|null $blocks
     *
     * @throws InvalidValueException
     * @throws MediaNotFoundException
     */
    public function content(StructureId $structureId, ?array $blocks, string $text): ContentBlocks
    {
        $content = null === $blocks || [] === $blocks ? ContentBlocks::fromPlainText($text) : ContentBlocks::fromArray($blocks);
        foreach ($content->mediaIds() as $mediaId) {
            $this->media($structureId, $mediaId->value());
        }

        return $content;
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
