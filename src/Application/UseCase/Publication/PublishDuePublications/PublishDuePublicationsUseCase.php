<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\PublishDuePublications;

use App\Application\Service\Publication\PublicationAccess;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Publication\PublicationTranslationAlreadyExistsException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ReadModel\Preference\RunReport;

/**
 * Scheduled job: scheduled articles whose date is reached become published (they are already
 * shown from that date on; this makes their state say so). Idempotent.
 *
 * @implements UseCaseInterface<PublishDuePublicationsRequest, PublishDuePublicationsResponse>
 */
final readonly class PublishDuePublicationsUseCase implements UseCaseInterface
{
    public function __construct(
        private PublicationRepositoryInterface $publications,
        private WorkflowEngineInterface $workflow,
        private ClockInterface $clock,
    ) {}

    /**
     * @param PublishDuePublicationsRequest $request
     *
     * @throws TransitionNotAllowedException
     * @throws PublicationSlugAlreadyUsedException
     * @throws PublicationTranslationAlreadyExistsException
     */
    public function execute(UseCaseRequestInterface $request): PublishDuePublicationsResponse
    {
        $now = $this->clock->now();
        $due = $this->publications->dueScheduled($now);
        foreach ($due as $publication) {
            $publication->touch($now);
            $this->workflow->apply(PublicationAccess::WORKFLOW, $publication, 'publish');
            $this->publications->save($publication);
        }

        return new PublishDuePublicationsResponse(new RunReport(\count($due)));
    }
}
