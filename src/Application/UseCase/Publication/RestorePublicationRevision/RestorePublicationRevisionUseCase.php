<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\RestorePublicationRevision;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationRevisionNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\PublicationRevisionRepositoryInterface;
use App\Domain\ReadModel\Publication\ManagedPublication;

/**
 * A coordinator brings back the title and text of an earlier version; this becomes a new version.
 *
 * @implements UseCaseInterface<RestorePublicationRevisionRequest, RestorePublicationRevisionResponse>
 */
final readonly class RestorePublicationRevisionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PublicationAccess $access,
        private PublicationViews $views,
        private PublicationRepositoryInterface $publications,
        private PublicationRevisionRepositoryInterface $revisions,
        private TransactionInterface $transaction,
        private ClockInterface $clock,
    ) {}

    /**
     * @param RestorePublicationRevisionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws PublicationRevisionNotFoundException
     * @throws PublicationSlugAlreadyUsedException
     */
    public function execute(UseCaseRequestInterface $request): RestorePublicationRevisionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $publication = $this->access->load($actor, $request->publicationId);
        $revision = $this->revisions->get($publication->id(), $request->number);
        $now = $this->clock->now();
        $publication->revise($revision->title(), $publication->slug(), $revision->content(), $now);
        $this->transaction->run(function () use ($publication, $actor, $now): void {
            $this->publications->save($publication);
            $this->access->keepRevision($publication, $actor, $now);
        });

        return new RestorePublicationRevisionResponse(new ManagedPublication($this->views->one($publication), $this->access->transitionsFor($actor, $publication)));
    }
}
