<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\WritePublication;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Publication;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Media\MediaNotFoundException;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A coordinator writes a news item of the structure's public site, in one of its languages (draft).
 *
 * @implements UseCaseInterface<WritePublicationRequest, WritePublicationResponse>
 */
final readonly class WritePublicationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PublicationAccess $access,
        private PublicationViews $views,
        private StructureRepositoryInterface $structures,
        private PublicationRepositoryInterface $publications,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
        private TransactionInterface $transaction,
    ) {}

    /**
     * @param WritePublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws InvalidPublicationException
     * @throws PublicationSlugAlreadyUsedException
     * @throws BlogCategoryNotFoundException
     * @throws MediaNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): WritePublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Coordinator);

        $language = new LanguageCode($request->language);
        $title = new Label($request->title, 160);
        $publication = Publication::write(
            PublicationId::make($this->idGenerator->generate()),
            $structure,
            $language,
            $title,
            $this->access->freeSlug($structure->id(), $language, $title, $request->slug),
            $this->access->content($structure->id(), $request->blocks, $request->body),
            $actor->id(),
            $this->clock->now(),
        );
        $publication->describeForSearchEngines(
            PublicationAccess::optionalLabel($request->metaTitle, 70),
            PublicationAccess::optionalLabel($request->metaDescription, 160),
        );
        $publication->present($this->access->media($structure->id(), $request->coverId)?->id(), null === $request->excerpt || '' === trim($request->excerpt) ? null : new Text($request->excerpt, 300));
        $publication->classify($this->access->category($structure->id(), $request->categoryId), new SlugList($request->tags));
        $this->transaction->run(function () use ($publication, $actor): void {
            $this->publications->save($publication);
            $this->access->keepRevision($publication, $actor, $publication->createdAt());
        });

        return new WritePublicationResponse($this->views->one($publication));
    }
}
