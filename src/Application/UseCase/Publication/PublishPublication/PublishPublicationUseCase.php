<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\PublishPublication;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ReadModel\Publication\PublicationDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Publication\PublicationId;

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
        private ClockInterface $clock,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param PublishPublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws InvalidPublicationException
     */
    public function execute(UseCaseRequestInterface $request): PublishPublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $publication = $this->publications->get(PublicationId::make($request->publicationId, $this->idValidator));
        } catch (InvalidValueException) {
            throw PublicationNotFoundException::withId($request->publicationId);
        }
        if (!$this->accessControl->has($actor, $publication->structureId(), HabilitationRole::Coordinator)) {
            throw PublicationNotFoundException::withId($request->publicationId);
        }
        $this->accessControl->require($actor, $publication->structureId(), HabilitationRole::Admin);
        $publication->publish($actor->id(), $this->clock->now());
        $this->publications->save($publication);

        return new PublishPublicationResponse(PublicationDetails::of($publication));
    }
}
