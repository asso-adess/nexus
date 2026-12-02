<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\PublishPublication;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Publication\PublicationTranslationAlreadyExistsException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;

/**
 * An administrator of the structure publishes an article on its public site right away (the
 * "publish" transition of the editorial workflow).
 *
 * @implements UseCaseInterface<PublishPublicationRequest, PublishPublicationResponse>
 */
final readonly class PublishPublicationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PublicationAccess $access,
        private PublicationViews $views,
        private PublicationRepositoryInterface $publications,
        private WorkflowEngineInterface $workflow,
        private ClockInterface $clock,
    ) {}

    /**
     * @param PublishPublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws TransitionNotAllowedException
     * @throws PublicationSlugAlreadyUsedException
     * @throws PublicationTranslationAlreadyExistsException
     */
    public function execute(UseCaseRequestInterface $request): PublishPublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $publication = $this->access->load($actor, $request->publicationId);
        $this->accessControl->require($actor, $publication->structureId(), PublicationAccess::roleFor('publish'));
        if (!$this->workflow->can(PublicationAccess::WORKFLOW, $publication, 'publish')) {
            throw new TransitionNotAllowedException(PublicationAccess::WORKFLOW, 'publish');
        }
        $publication->recordPublication($actor->id(), $this->clock->now());
        $this->workflow->apply(PublicationAccess::WORKFLOW, $publication, 'publish');
        $this->publications->save($publication);

        return new PublishPublicationResponse($this->views->one($publication));
    }
}
