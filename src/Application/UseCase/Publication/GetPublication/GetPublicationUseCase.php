<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublication;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Account;
use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Publication;
use App\Domain\Entity\PublicationRevision;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\PublicationRevisionRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\BlogCategoryView;
use App\Domain\ReadModel\Publication\ManagedPublication;
use App\Domain\ReadModel\Publication\PublicationEditor;
use App\Domain\ReadModel\Publication\RevisionView;
use App\Domain\ReadModel\Publication\TranslationView;

/**
 * An article as its structure's coordinators revise it: content, history and possible transitions.
 *
 * @implements UseCaseInterface<GetPublicationRequest, GetPublicationResponse>
 */
final readonly class GetPublicationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PublicationAccess $access,
        private PublicationViews $views,
        private PublicationRevisionRepositoryInterface $revisions,
        private BlogCategoryRepositoryInterface $categories,
        private StructureRepositoryInterface $structures,
        private AccountRepositoryInterface $accounts,
        private PublicationRepositoryInterface $publications,
    ) {}

    /**
     * @param GetPublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetPublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $publication = $this->access->load($actor, $request->publicationId);
        $structure = $this->structures->get($publication->structureId());
        $names = [];
        $translations = $this->publications->translations($publication);
        $written = [$publication->language()->value(), ...array_map(static fn (Publication $translation): string => $translation->language()->value(), $translations)];

        return new GetPublicationResponse(new PublicationEditor(
            $structure->code()->value(),
            new ManagedPublication($this->views->one($publication), $this->access->transitionsFor($actor, $publication)),
            array_map(function (PublicationRevision $revision) use (&$names): RevisionView {
                $editor = $revision->editorId()->value();
                $names[$editor] ??= $this->name($revision);

                return new RevisionView($revision->number(), $revision->title()->value(), $revision->content()->plainText(), $names[$editor], $revision->createdAt());
            }, $this->revisions->ofPublication($publication->id())),
            array_map(
                static fn (BlogCategory $category): BlogCategoryView => BlogCategoryView::of($category, $publication->language()),
                $this->categories->ofStructure($publication->structureId()),
            ),
            $this->views->library($publication->structureId()),
            array_map(TranslationView::of(...), $translations),
            array_values(array_diff($structure->languages()->codes(), $written)),
        ));
    }

    private function name(PublicationRevision $revision): string
    {
        try {
            return $this->accounts->get($revision->editorId())->displayName()->value();
        } catch (AccountNotFoundException) {
            return '';
        }
    }
}
