<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\EditPublication;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ReadModel\Publication\ManagedPublication;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator revises an article, whatever its state (a published article changes online); the
 * new version is kept in its history. Its address only changes when a new one is given.
 *
 * @implements UseCaseInterface<EditPublicationRequest, EditPublicationResponse>
 */
final readonly class EditPublicationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PublicationAccess $access,
        private PublicationViews $views,
        private PublicationRepositoryInterface $publications,
        private TransactionInterface $transaction,
        private ClockInterface $clock,
    ) {}

    /**
     * @param EditPublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws BlogCategoryNotFoundException
     * @throws MediaNotFoundException
     * @throws InvalidPublicationException
     * @throws PublicationSlugAlreadyUsedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): EditPublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $publication = $this->access->load($actor, $request->publicationId);
        $title = new Label($request->title, 160);
        $slug = null === $request->slug || '' === trim($request->slug) || $request->slug === $publication->slug()->value()
            ? $publication->slug()
            : $this->access->freeSlug($publication->structureId(), $publication->language(), $title, $request->slug, $publication->id());
        $now = $this->clock->now();
        $publication->revise($title, $slug, $this->access->content($publication->structureId(), $request->blocks, $request->body), $now);
        $publication->present($this->access->media($publication->structureId(), $request->coverId)?->id(), null === $request->excerpt || '' === trim($request->excerpt) ? null : new Text($request->excerpt, 300));
        $publication->describeForSearchEngines(
            PublicationAccess::optionalLabel($request->metaTitle, 70),
            PublicationAccess::optionalLabel($request->metaDescription, 160),
        );
        $publication->classify($this->access->category($publication->structureId(), $request->categoryId), new SlugList($request->tags));
        $this->transaction->run(function () use ($publication, $actor, $now): void {
            $this->publications->save($publication);
            $this->access->keepRevision($publication, $actor, $now);
        });

        return new EditPublicationResponse(new ManagedPublication($this->views->one($publication), $this->access->transitionsFor($actor, $publication)));
    }
}
