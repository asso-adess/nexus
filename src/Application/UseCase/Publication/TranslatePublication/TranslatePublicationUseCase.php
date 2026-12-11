<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\TranslatePublication;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Publication;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Publication\PublicationTranslationAlreadyExistsException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;

/**
 * A coordinator starts the translation of an article in another language of the structure: a
 * draft linked to the article, starting from its content.
 *
 * @implements UseCaseInterface<TranslatePublicationRequest, TranslatePublicationResponse>
 */
final readonly class TranslatePublicationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PublicationAccess $access,
        private PublicationViews $views,
        private StructureRepositoryInterface $structures,
        private PublicationRepositoryInterface $publications,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
        private TransactionInterface $transaction,
    ) {}

    /**
     * @param TranslatePublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws StructureNotFoundException
     * @throws InvalidPublicationException
     * @throws PublicationSlugAlreadyUsedException
     * @throws PublicationTranslationAlreadyExistsException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): TranslatePublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $source = $this->access->load($actor, $request->publicationId);
        $structure = $this->structures->get($source->structureId());
        $language = new LanguageCode($request->language);
        foreach ($this->publications->translations($source) as $translation) {
            if ($translation->language()->equals($language)) {
                throw PublicationTranslationAlreadyExistsException::inLanguage($language->value());
            }
        }
        $title = new Label($request->title, 160);
        $now = $this->clock->now();
        $translation = Publication::translate(
            PublicationId::make($this->idGenerator->generate()),
            $source,
            $structure,
            $language,
            $title,
            $this->access->freeSlug($structure->id(), $language, $title, $request->slug),
            $actor->id(),
            $now,
        );
        $this->transaction->run(function () use ($translation, $actor, $now): void {
            $this->publications->save($translation);
            $this->access->keepRevision($translation, $actor, $now);
        });

        return new TranslatePublicationResponse($this->views->one($translation));
    }
}
