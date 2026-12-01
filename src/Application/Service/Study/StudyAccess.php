<?php

declare(strict_types=1);

namespace App\Application\Service\Study;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\Study;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Study\StudyNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ReadModel\Study\StudyDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Study\StudyId;
use App\Domain\ValueObject\Study\StudyStatus;

/**
 * Who may read and act on a study (ADR 0012): members of its structure read it, the lead and the
 * contributors write and submit it, coordinators other than the lead review it.
 */
final readonly class StudyAccess
{
    public const string WORKFLOW = 'study';

    public function __construct(
        private StudyRepositoryInterface $studies,
        private AccountRepositoryInterface $accounts,
        private AccessControl $accessControl,
        private WorkflowEngineInterface $workflow,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * A study of a structure the actor belongs to; others do not see it exist.
     *
     * @throws StudyNotFoundException
     */
    public function load(Account $actor, string $studyId): Study
    {
        try {
            $study = $this->studies->get(StudyId::make($studyId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StudyNotFoundException::withId($studyId);
        }
        if (!$this->accessControl->has($actor, $study->structureId(), HabilitationRole::Member)) {
            throw StudyNotFoundException::withId($studyId);
        }

        return $study;
    }

    public function isWriter(Account $actor, Study $study): bool
    {
        if ($study->isLedBy($actor->id())) {
            return true;
        }
        foreach ($this->studies->contributorsOf($study->id()) as $contributor) {
            if ($contributor->accountId()->equals($actor->id())) {
                return true;
            }
        }

        return false;
    }

    public function manages(Account $actor, Study $study): bool
    {
        return $study->isLedBy($actor->id()) || $this->accessControl->has($actor, $study->structureId(), HabilitationRole::Admin);
    }

    public function reviews(Account $actor, Study $study): bool
    {
        return !$study->isLedBy($actor->id()) && $this->accessControl->has($actor, $study->structureId(), HabilitationRole::Coordinator);
    }

    /**
     * Whether the actor may apply the transition now (role and workflow place; the business checks
     * such as "an analysis is written" are the use case's).
     */
    public function allows(Account $actor, Study $study, string $transition): bool
    {
        $role = match ($transition) {
            'submit' => null !== $study->analysis() && $this->isWriter($actor, $study),
            'request_changes', 'validate' => $this->reviews($actor, $study),
            'publish' => $this->manages($actor, $study) || $this->accessControl->has($actor, $study->structureId(), HabilitationRole::Coordinator),
            default => false,
        };

        return $role && $this->workflow->can(self::WORKFLOW, $study, $transition);
    }

    /**
     * @throws AccountNotFoundException
     */
    public function present(Account $actor, Study $study): StudyDetails
    {
        $contributors = array_map(
            fn ($contributor): string => $this->accounts->get($contributor->accountId())->displayName()->value(),
            $this->studies->contributorsOf($study->id()),
        );

        return new StudyDetails(
            $study->id()->value(),
            $study->structureId()->value(),
            $study->title()->value(),
            $study->problem()->value(),
            $study->analysis()?->value(),
            $study->status()->value,
            $this->accounts->get($study->leadId())->displayName()->value(),
            $contributors,
            $study->articleId()?->value(),
            StudyStatus::Draft === $study->status() && $this->isWriter($actor, $study),
            $this->manages($actor, $study),
            array_values(array_filter(['submit', 'request_changes', 'validate', 'publish'], fn (string $transition): bool => $this->allows($actor, $study, $transition))),
        );
    }

    /**
     * @throws ActionNotAllowedException
     */
    public function requireMember(Account $actor, Study $study): void
    {
        $this->accessControl->require($actor, $study->structureId(), HabilitationRole::Member);
    }
}
