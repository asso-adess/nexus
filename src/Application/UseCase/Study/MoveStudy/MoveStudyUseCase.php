<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\MoveStudy;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Study\StudyAccess;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Study\InvalidStudyException;
use App\Domain\Exception\Study\NotInvolvedInStudyException;
use App\Domain\Exception\Study\StudyNotFoundException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * Review of a study: the lead or a contributor submits it, a coordinator other than the lead
 * validates it or asks for changes.
 *
 * @implements UseCaseInterface<MoveStudyRequest, MoveStudyResponse>
 */
final readonly class MoveStudyUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StudyAccess $studyAccess,
        private StudyRepositoryInterface $studies,
        private WorkflowEngineInterface $workflow,
        private ClockInterface $clock,
    ) {}

    /**
     * @param MoveStudyRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StudyNotFoundException
     * @throws NotInvolvedInStudyException
     * @throws InvalidStudyException
     * @throws TransitionNotAllowedException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): MoveStudyResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $study = $this->studyAccess->load($actor, $request->studyId);
        switch ($request->transition) {
            case 'submit':
                if (!$this->studyAccess->isWriter($actor, $study)) {
                    throw NotInvolvedInStudyException::create();
                }
                $study->assertSubmittable();
                break;
            case 'request_changes':
            case 'validate':
                $this->accessControl->require($actor, $study->structureId(), HabilitationRole::Coordinator);
                $study->assertReviewableBy($actor->id());
                break;
            default:
                throw InvalidStudyException::unknownTransition();
        }
        $this->workflow->apply(StudyAccess::WORKFLOW, $study, $request->transition);
        $study->touch($this->clock->now());
        $this->studies->save($study);

        return new MoveStudyResponse($this->studyAccess->present($actor, $study));
    }
}
