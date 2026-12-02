<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\PublishPublication;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * An administrator of the structure publishes a news item on its public site.
 *
 * @implements UseCaseInterface<PublishPublicationRequest, PublishPublicationResponse>
 */
final readonly class PublishPublicationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PublicationRepositoryInterface $publications,
        private PublicationAccess $access,
        private PublicationViews $views,
        private ClockInterface $clock,
    ) {}

    /**
     * @param PublishPublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws InvalidPublicationException
     * @throws PublicationSlugAlreadyUsedException
     */
    public function execute(UseCaseRequestInterface $request): PublishPublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $publication = $this->access->load($actor, $request->publicationId);
        $this->accessControl->require($actor, $publication->structureId(), HabilitationRole::Admin);
        $publication->publish($actor->id(), $this->clock->now());
        $this->publications->save($publication);

        return new PublishPublicationResponse($this->views->one($publication));
    }
}
