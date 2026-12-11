<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\MovePublication;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Publication\InvalidPublicationException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Publication\PublicationTranslationAlreadyExistsException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ReadModel\Publication\ManagedPublication;

/**
 * Editorial workflow of an article: a coordinator submits it for review; an administrator of the
 * structure publishes it, schedules it at a future date, cancels the schedule, unpublishes it or
 * sends it back to its author.
 *
 * @implements UseCaseInterface<MovePublicationRequest, MovePublicationResponse>
 */
final readonly class MovePublicationUseCase implements UseCaseInterface
{
    private const array TRANSITIONS = ['submit', 'request_changes', 'publish', 'schedule', 'unschedule', 'unpublish'];

    public function __construct(
        private AccessControl $accessControl,
        private PublicationAccess $access,
        private PublicationViews $views,
        private PublicationRepositoryInterface $publications,
        private WorkflowEngineInterface $workflow,
        private ClockInterface $clock,
    ) {}

    /**
     * @param MovePublicationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws PublicationNotFoundException
     * @throws InvalidPublicationException
     * @throws TransitionNotAllowedException
     * @throws PublicationSlugAlreadyUsedException
     * @throws PublicationTranslationAlreadyExistsException
     */
    public function execute(UseCaseRequestInterface $request): MovePublicationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $publication = $this->access->load($actor, $request->publicationId);
        if (!\in_array($request->transition, self::TRANSITIONS, true)) {
            throw InvalidPublicationException::unknownTransition();
        }
        $this->accessControl->require($actor, $publication->structureId(), PublicationAccess::roleFor($request->transition));
        if (!$this->workflow->can(PublicationAccess::WORKFLOW, $publication, $request->transition)) {
            throw new TransitionNotAllowedException(PublicationAccess::WORKFLOW, $request->transition);
        }

        $now = $this->clock->now();
        match ($request->transition) {
            'publish' => $publication->recordPublication($actor->id(), $now),
            'schedule' => $publication->recordSchedule($actor->id(), self::date($request->publishAt), $now),
            'unschedule' => $publication->recordUnschedule($now),
            default => $publication->touch($now),
        };
        $this->workflow->apply(PublicationAccess::WORKFLOW, $publication, $request->transition);
        $this->publications->save($publication);

        return new MovePublicationResponse(new ManagedPublication($this->views->one($publication), $this->access->transitionsFor($actor, $publication)));
    }

    /**
     * @throws InvalidPublicationException
     */
    private static function date(?string $value): \DateTimeImmutable
    {
        try {
            return new \DateTimeImmutable($value ?? throw InvalidPublicationException::missingScheduleDate());
        } catch (\DateMalformedStringException) {
            throw InvalidPublicationException::missingScheduleDate();
        }
    }
}
