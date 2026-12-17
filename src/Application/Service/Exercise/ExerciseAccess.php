<?php

declare(strict_types=1);

namespace App\Application\Service\Exercise;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\Exercise;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Activation\ComponentAccessInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ReadModel\Exercise\ExerciseDetails;
use App\Domain\ReadModel\Exercise\ExerciseParticipantView;
use App\Domain\ReadModel\Exercise\InjectView;
use App\Domain\ReadModel\Exercise\LessonView;
use App\Domain\ReadModel\Exercise\TimelineEntry;
use App\Domain\ValueObject\Activation\Component;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * Loads an exercise for an actor of its structure, and presents it: coordinators see every inject
 * and the conduct steps, players only the injects already released.
 */
final readonly class ExerciseAccess
{
    public const string WORKFLOW = 'exercise';

    public function __construct(
        private ExerciseRepositoryInterface $exercises,
        private AccountRepositoryInterface $accounts,
        private AccessControl $accessControl,
        private WorkflowEngineInterface $workflow,
        private ComponentAccessInterface $components,
    ) {}

    /**
     * ADESS Global Crisis stays closed, for everyone, until member organisations, their
     * habilitated representatives and their spaces are operational and validated; it opens only
     * in an isolated demonstration with fictitious data.
     *
     * @throws ComponentClosedException
     */
    public function requireOpen(): void
    {
        if (!$this->components->isOpen(Component::GlobalCrisis)) {
            throw ComponentClosedException::globalCrisis();
        }
    }

    /**
     * @throws ExerciseNotFoundException
     * @throws ActionNotAllowedException
     * @throws ComponentClosedException
     */
    public function load(Account $actor, string $exerciseId, HabilitationRole $role = HabilitationRole::Member): Exercise
    {
        $this->requireOpen();
        try {
            $exercise = $this->exercises->get(ExerciseId::make($exerciseId));
        } catch (InvalidValueException) {
            throw ExerciseNotFoundException::withId($exerciseId);
        }
        $this->accessControl->require($actor, $exercise->structureId(), $role);

        return $exercise;
    }

    /**
     * @throws AccountNotFoundException
     */
    public function present(Account $actor, Exercise $exercise): ExerciseDetails
    {
        $participants = [];
        $registered = false;
        foreach ($this->exercises->participantsOf($exercise->id()) as $participant) {
            $registered = $registered || $participant->accountId()->equals($actor->id());
            $participants[] = new ExerciseParticipantView($participant->accountId()->value(), $this->accounts->get($participant->accountId())->displayName()->value(), $participant->registeredAt());
        }

        $canManage = $this->accessControl->has($actor, $exercise->structureId(), HabilitationRole::Coordinator);
        $injects = [];
        $timeline = [];
        foreach ($this->exercises->injectsOf($exercise->id()) as $inject) {
            if ($canManage || $inject->isReleased()) {
                $injects[] = InjectView::of($inject);
            }
            if (null !== $releasedAt = $inject->releasedAt()) {
                $timeline[] = new TimelineEntry($releasedAt, 'inject', $inject->title()->value());
            }
        }
        if (null !== $startedAt = $exercise->startedAt()) {
            $timeline[] = new TimelineEntry($startedAt, 'started');
        }
        if (null !== $finishedAt = $exercise->finishedAt()) {
            $timeline[] = new TimelineEntry($finishedAt, 'finished');
        }
        $order = ['started' => 0, 'inject' => 1, 'finished' => 2];
        usort($timeline, static fn (TimelineEntry $a, TimelineEntry $b): int => [$a->at, $order[$a->event] ?? 1] <=> [$b->at, $order[$b->event] ?? 1]);

        return new ExerciseDetails(
            $exercise->id()->value(),
            $exercise->structureId()->value(),
            $exercise->title()->value(),
            $exercise->scenario()->value(),
            $exercise->scheduledOn()->value(),
            $exercise->status()->value,
            $participants,
            $registered,
            $canManage,
            $injects,
            $timeline,
            $canManage ? $this->workflow->enabledTransitions(self::WORKFLOW, $exercise) : [],
            array_map(LessonView::of(...), $this->exercises->lessonsOf($exercise->id())),
        );
    }
}
